<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Kelas;
use App\Models\TodoItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TugasController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (strtolower($user->role) === 'murid') {
            $tugas = Tugas::with('kelas')
                ->where('kelas_id', $user->kelas_id)
                ->latest()
                ->get();
        } else {
            $tugas = Tugas::with('kelas')->latest()->get();
        }

        return view('backend.pages.tugas.index', compact('tugas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('backend.pages.tugas.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pembuatan' => 'required|date_format:Y-m-d\TH:i',
            'tanggal_pengiriman' => 'required|date_format:Y-m-d\TH:i|after:tanggal_pembuatan',
            'kelas_id' => 'required|exists:kelas,id',
            'todo_items' => 'required|array',
            'todo_items.*' => 'required|string|max:255',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:5120',
        ]);

        $tugas = Tugas::create([
            'tanggal_pembuatan' => Carbon::createFromFormat('Y-m-d\TH:i', $request->tanggal_pembuatan),
            'tanggal_pengiriman' => Carbon::createFromFormat('Y-m-d\TH:i', $request->tanggal_pengiriman),
            'kelas_id' => $request->kelas_id,
        ]);

        foreach ($request->todo_items as $item) {
            $tugas->todoItems()->create([
                'description' => $item,
                'completed' => false
            ]);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tugas'), $fileName);
            $tugas->update(['file' => 'uploads/tugas/' . $fileName]);
        }

        return redirect()->route('tugase.index')->with('success', 'Tugas berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);
        $kelas = Kelas::all();
        return view('backend.pages.tugas.edit', compact('tugas', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        $request->validate([
            'tanggal_pembuatan' => 'required|date',
            'tanggal_pengiriman' => 'required|date|after:tanggal_pembuatan',
            'kelas_id' => 'required|exists:kelas,id',
            'todo_items' => 'required|array',
            'todo_items.*.id' => 'sometimes|exists:todo_items,id',
            'todo_items.*.description' => 'required|string|max:255',
            'todo_items.*.completed' => 'sometimes|boolean',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:5120',
        ]);

        // Update data dasar tugas
        $tugas->update([
            'tanggal_pembuatan' => $request->tanggal_pembuatan,
            'tanggal_pengiriman' => $request->tanggal_pengiriman,
            'kelas_id' => $request->kelas_id,
        ]);

        // Handle todo items
        $existingIds = $tugas->todoItems->pluck('id')->toArray();
        $updatedIds = [];

        foreach ($request->todo_items as $itemData) {
            if (isset($itemData['id'])) {
                // Update existing item
                $todoItem = $tugas->todoItems()->find($itemData['id']);
                $todoItem->update([
                    'description' => $itemData['description'],
                    'completed' => $itemData['completed'] ?? false
                ]);
                $updatedIds[] = $itemData['id'];
            } else {
                // Create new item
                $tugas->todoItems()->create([
                    'description' => $itemData['description'],
                    'completed' => $itemData['completed'] ?? false
                ]);
            }
        }

        // Delete items that were removed
        $itemsToDelete = array_diff($existingIds, $updatedIds);
        if (!empty($itemsToDelete)) {
            $tugas->todoItems()->whereIn('id', $itemsToDelete)->delete();
        }

        // Handle file update
        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($tugas->file && file_exists(public_path($tugas->file))) {
                unlink(public_path($tugas->file));
            }

            // Move new file
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tugas'), $fileName);
            $tugas->update(['file' => 'uploads/tugas/' . $fileName]);
        }

        return redirect()->route('tugase.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        // Delete all related todo items
        $tugas->todoItems()->delete();

        // Delete associated file
        if ($tugas->file && file_exists(public_path($tugas->file))) {
            unlink(public_path($tugas->file));
        }

        // Delete the task
        $tugas->delete();

        return redirect()->route('tugase.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function download($id)
    {
        $tugas = Tugas::findOrFail($id);

        if (!$tugas->file) {
            return back()->with('error', 'File tugas tidak ditemukan.');
        }

        $filePath = public_path($tugas->file);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File tugas tidak ditemukan.');
        }

        return response()->download($filePath);
    }
}
