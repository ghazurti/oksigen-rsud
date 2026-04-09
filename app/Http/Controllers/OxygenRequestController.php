<?php

namespace App\Http\Controllers;

use App\Models\OxygenRequest;
use App\Services\KhanzaService;
use Illuminate\Http\Request;

class OxygenRequestController extends Controller
{
    protected $khanza;

    public function __construct(KhanzaService $khanza)
    {
        $this->khanza = $khanza;
    }

    public function index(Request $request)
    {
        $query = OxygenRequest::latest();

        // 1. Filter by Role & Unit (penerima and superadmin see everything)
        if (!in_array(auth()->user()->role, ['penerima', 'superadmin'])) {
            $query->where(function($q) {
                $q->where('user_id', auth()->id());
                
                if (auth()->user()->unit) {
                    $unit = strtoupper(auth()->user()->unit);
                    if ($unit === 'IGD') {
                        $q->orWhere('source', 'IGD');
                    } elseif ($unit === 'RANAP') {
                        $q->orWhere('source', 'Ranap');
                    } else {
                        // For specific units (e.g. CVCU, Melati), search in the room column
                        $q->orWhere('room', 'LIKE', '%' . $unit . '%');
                    }
                }
            });
        }

        // 2. Filter by Tab (Source)
        if ($request->has('tab')) {
            if ($request->tab === 'igd') {
                $query->where('source', 'IGD');
            } elseif ($request->tab === 'ranap') {
                $query->where('source', 'Ranap');
            }
        }

        // 3. Get Stock Summary
        $stocks = \App\Models\OxygenStock::all();

        $requests = $query->get();
        return view('oxygen.index', compact('requests', 'stocks'));
    }

    public function create()
    {
        $patients = $this->khanza->getActivePatients();
        $user = auth()->user();

        // Filter patients by user's unit if assigned
        if (!in_array($user->role, ['penerima', 'superadmin']) && $user->unit) {
            $unit = strtoupper($user->unit);
            $patients = $patients->filter(function($p) use ($unit) {
                if ($unit === 'IGD') {
                    return $p->source === 'IGD';
                } elseif ($unit === 'RANAP') {
                    return $p->source === 'Ranap';
                }
                // For other units (e.g. CVCU), match with room_name (nm_bangsal)
                return str_contains(strtoupper($p->room_name), $unit);
            });
        }

        return view('oxygen.create', compact('patients'));
    }

    public function report(Request $request)
    {
        // Only 'penerima' and 'superadmin' can view reports
        if (!in_array(auth()->user()->role, ['penerima', 'superadmin'])) {
            return redirect()->route('oxygen.index')->with('error', 'Akses ditolak.');
        }

        $query = OxygenRequest::query();

        // Filter by Date Range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by Unit
        if ($request->filled('unit')) {
            $unit = $request->unit;
            if (strtoupper($unit) === 'IGD') {
                $query->where('source', 'IGD');
            } else {
                $query->where('room', 'LIKE', '%' . $unit . '%');
            }
        }

        $reports = $query->latest()->get();

        // Calculate Summaries
        $summary = [
            'total_requested' => $reports->sum('quantity'),
            'total_received' => $reports->sum('received_quantity'),
            'total_requests' => $reports->count(),
            'approved_requests' => $reports->where('status', 'Disetujui')->count(),
        ];

        return view('oxygen.report', compact('reports', 'summary'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_rawat' => 'required|string',
            'patient_name' => 'required|string',
            'room' => 'required|string',
            'source' => 'required|in:IGD,Ranap',
            'quantity' => 'required|numeric|min:1',
            'selected_unit' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Convert units to Kubik for database consistency
        if ($validated['selected_unit'] === 'Tabung Besar') {
            $validated['quantity'] = $validated['quantity'] * 6;
        } elseif ($validated['selected_unit'] === 'Tabung Kecil') {
            $validated['quantity'] = $validated['quantity'] * 1;
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        OxygenRequest::create($validated);

        return redirect()->route('oxygen.index')->with('success', 'Permintaan oksigen berhasil dikirim.');
    }

    public function updateStatus(Request $request, OxygenRequest $oxygenRequest)
    {
        $user = auth()->user();
        
        // Authorization Logic:
        // 1. Oxygen Staff (penerima/superadmin) can update anything
        // 2. The original creator (user_id match) can update
        // 3. Anyone in the same unit (unit match) can update
        $isAuthorized = in_array($user->role, ['penerima', 'superadmin']) || 
                        ($oxygenRequest->user_id === $user->id) ||
                        ($user->unit && (
                            strtoupper($oxygenRequest->room) === strtoupper($user->unit) || 
                            str_contains(strtoupper($oxygenRequest->room), strtoupper($user->unit)) ||
                            ($user->unit === 'IGD' && $oxygenRequest->source === 'IGD')
                        ));

        if (!$isAuthorized) {
            return back()->with('error', 'Anda tidak memiliki hak untuk memperbarui permintaan ini.');
        }

        $request->validate([
            'status' => 'required|in:pending,approved,delivered,cancelled',
            'received_quantity' => 'nullable|numeric|min:0',
            'stock_id' => 'nullable|exists:oxygen_stocks,id'
        ]);

        try {
            \Illuminate\Support\Facades\DB::transaction(function() use ($request, $oxygenRequest) {
                $oldStatus = $oxygenRequest->status;
                $newStatus = $request->status;
                $receivedQty = $request->received_quantity ?? 0;

                // Logic for Stock Reduction:
                // Only reduce stock if status changes to 'delivered' (Diterima) for the first time
                if ($newStatus === 'delivered' && $oldStatus !== 'delivered' && $request->stock_id) {
                    $stock = \App\Models\OxygenStock::lockForUpdate()->find($request->stock_id);
                    if ($stock) {
                        if ($stock->quantity < $receivedQty) {
                            throw new \Exception("Stok {$stock->name} tidak mencukupi (Tersisa: {$stock->quantity}). Silakan lapor Staf Oksigen.");
                        }
                        $stock->decrement('quantity', $receivedQty);
                    }
                }

                // Update the request record
                $oxygenRequest->update([
                    'status' => $newStatus,
                    'received_quantity' => $receivedQty
                ]);
            });

            return back()->with('success', 'Status permintaan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
