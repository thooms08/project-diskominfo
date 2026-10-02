<?php

namespace App\Http\Controllers;

use App\Models\Socmed;
use App\Models\SInstation;
use App\Models\Simage;
use App\Models\DocumentBundle;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Mpdf\Mpdf;

class DSocmedController extends Controller
{
    /** Halaman form buat Lampiran Media Sosial. */
    public function create(Request $request)
    {
        $bundleUuid = $request->query('bundle_uuid');
        return view('dashboard.document.action.medsos', compact('bundleUuid'));
    }

    /** Simpan Lampiran Media Sosial. */
    public function store(Request $request)
    {
        $request->validate([
            'rows'                       => 'required|array|min:1',
            'rows.*.socmed_account'      => 'required|string|max:255',
            'rows.*.images'              => 'nullable|array',
            'rows.*.images.*'            => 'image|mimes:jpeg,png,webp|max:2048',
            'rows.*.news'                => 'required|string',
            'rows.*.instations'          => 'required|array|min:1',
            'rows.*.instations.*'        => 'required|string|max:255',
        ], [
            'rows.required'                  => 'Minimal satu baris data wajib diisi.',
            'rows.*.socmed_account.required' => 'Akun medsos wajib diisi.',
            'rows.*.images.*.image'          => 'File harus berupa gambar.',
            'rows.*.images.*.mimes'          => 'Format gambar harus JPG, PNG, atau WEBP.',
            'rows.*.images.*.max'            => 'Ukuran gambar maksimal 2 MB.',
            'rows.*.news.required'           => 'Isi berita wajib diisi.',
            'rows.*.instations.required'     => 'Minimal satu instansi wajib diisi.',
            'rows.*.instations.*.required'   => 'Nama instansi tidak boleh kosong.',
        ]);

        Storage::disk('public')->makeDirectory('assets/socmed-images');

        $groupUuid   = (string) Str::uuid();
        $firstSocmed = null;

        foreach ($request->rows as $rowData) {
            $socmed = Socmed::create([
                'group_uuid'     => $groupUuid,
                'socmed_account' => $rowData['socmed_account'],
                'news'           => $rowData['news'],
            ]);

            if (!empty($rowData['images'])) {
                foreach ($rowData['images'] as $imageFile) {
                    if ($imageFile && $imageFile->isValid()) {
                        $imageName = uniqid('socmed_', true) . '.' . $imageFile->getClientOriginalExtension();
                        $imageFile->storeAs('assets/socmed-images', $imageName, 'public');
                        Simage::create(['socmed_id' => $socmed->id, 'image' => $imageName]);
                    }
                }
            }

            foreach ($rowData['instations'] as $instName) {
                SInstation::create(['socmed_id' => $socmed->id, 'name' => $instName]);
            }

            if (!$firstSocmed) $firstSocmed = $socmed;
        }

        $bundleUuid = $request->input('bundle_uuid');
        if ($bundleUuid) {
            $existingBundle = DocumentBundle::where('uuid', $bundleUuid)->first();
            if ($existingBundle) {
                $existingBundle->update(['socmed_id' => $firstSocmed->id]);
            } else {
                DocumentBundle::create(['socmed_id' => $firstSocmed->id]);
            }
        } else {
            DocumentBundle::create(['socmed_id' => $firstSocmed->id]);
        }

        ActivityLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'create',
            'document_type'  => 'medsos',
            'document_label' => $firstSocmed->socmed_account,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            $response = [
                'success' => true,
                'message' => 'Lampiran Media Sosial berhasil disimpan.',
                'uuid'    => $firstSocmed->uuid,
            ];
            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.social-media.download-pdf', $firstSocmed->uuid);
            }
            return response()->json($response);
        }

        return redirect()->route('documents.index')->with('success', 'Lampiran Media Sosial berhasil disimpan.');
    }

    /** Download PDF Lampiran Media Sosial. */
    public function downloadPdf(Socmed $socmed)
    {
        if ($socmed->group_uuid) {
            $allRows = Socmed::where('group_uuid', $socmed->group_uuid)
                ->orderBy('id')
                ->with('s_instations', 's_images')
                ->get();
        } else {
            $allRows = collect([$socmed->load('s_instations', 's_images')]);
        }

        $rows = $allRows->map(function ($row) {
            $imagePaths = [];
            foreach ($row->s_images as $img) {
                $p = storage_path('app/public/assets/socmed-images/' . $img->image);
                if (file_exists($p)) $imagePaths[] = $p;
            }
            return [
                'socmed_account' => $row->socmed_account,
                'news'           => $row->news,
                'image_paths'    => $imagePaths,
                'instations'     => $row->s_instations->pluck('name')->toArray(),
            ];
        })->toArray();

        $html = view('dashboard.document.generate.pdf-medsos', compact('socmed', 'rows'))->render();

        $mpdf = new Mpdf([
            'mode'              => 'utf-8',
            'format'            => 'A4',
            'orientation'       => 'P',
            'margin_top'        => 5,
            'margin_right'      => 15,
            'margin_bottom'     => 21,
            'margin_left'       => 17.5,
            'margin_header'     => 0,
            'margin_footer'     => 0,
            'default_font'      => 'dejavusans',
            'default_font_size' => 11,
            'tempDir'           => storage_path('app/mpdf-tmp'),
        ]);
        $mpdf->setBasePath(public_path());
        $mpdf->WriteHTML($html);

        $filename = 'Lampiran-Media-Sosial-' . $socmed->created_at->format('d-m-Y') . '.pdf';

        return response(
            $mpdf->Output($filename, \Mpdf\Output\Destination::STRING_RETURN),
            200,
            [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    /** Halaman form edit Lampiran Media Sosial. */
    public function edit(Socmed $socmed)
    {
        if ($socmed->group_uuid) {
            $allRows = Socmed::where('group_uuid', $socmed->group_uuid)
                ->orderBy('id')
                ->with('s_instations', 's_images')
                ->get();
        } else {
            $allRows = collect([$socmed->load('s_instations', 's_images')]);
        }

        return view('dashboard.document.action.medsos', compact('socmed', 'allRows'));
    }

    /** Update Lampiran Media Sosial. */
    public function update(Request $request, Socmed $socmed)
    {
        $request->validate([
            'rows'                       => 'required|array|min:1',
            'rows.*.socmed_account'      => 'required|string|max:255',
            'rows.*.images'              => 'nullable|array',
            'rows.*.images.*'            => 'image|mimes:jpeg,png,webp|max:2048',
            'rows.*.news'                => 'required|string',
            'rows.*.instations'          => 'required|array|min:1',
            'rows.*.instations.*'        => 'required|string|max:255',
        ], [
            'rows.required'                  => 'Minimal satu baris data wajib diisi.',
            'rows.*.socmed_account.required' => 'Akun medsos wajib diisi.',
            'rows.*.images.*.image'          => 'File harus berupa gambar.',
            'rows.*.images.*.mimes'          => 'Format gambar harus JPG, PNG, atau WEBP.',
            'rows.*.images.*.max'            => 'Ukuran gambar maksimal 2 MB.',
            'rows.*.news.required'           => 'Isi berita wajib diisi.',
            'rows.*.instations.required'     => 'Minimal satu instansi wajib diisi.',
            'rows.*.instations.*.required'   => 'Nama instansi tidak boleh kosong.',
        ]);

        // Simpan referensi bundle SEBELUM hapus record lama (nullOnDelete)
        $bundleToUpdate = DocumentBundle::where('socmed_id', $socmed->id)->first();

        $groupUuid = $socmed->group_uuid ?? (string) Str::uuid();
        $groupRows = $socmed->group_uuid
            ? Socmed::where('group_uuid', $socmed->group_uuid)->with('s_images')->get()
            : collect([$socmed->load('s_images')]);

        foreach ($groupRows as $row) {
            foreach ($row->s_images as $img) {
                Storage::disk('public')->delete('assets/socmed-images/' . $img->image);
            }
            $row->s_images()->delete();
            $row->s_instations()->delete();
            $row->delete();
        }

        $firstSocmed = null;
        Storage::disk('public')->makeDirectory('assets/socmed-images');

        foreach ($request->rows as $rowData) {
            $newSocmed = Socmed::create([
                'group_uuid'     => $groupUuid,
                'socmed_account' => $rowData['socmed_account'],
                'news'           => $rowData['news'],
            ]);

            if (!empty($rowData['images'])) {
                foreach ($rowData['images'] as $imageFile) {
                    if ($imageFile && $imageFile->isValid()) {
                        $imageName = uniqid('socmed_', true) . '.' . $imageFile->getClientOriginalExtension();
                        $imageFile->storeAs('assets/socmed-images', $imageName, 'public');
                        Simage::create(['socmed_id' => $newSocmed->id, 'image' => $imageName]);
                    }
                }
            }

            if (!empty($rowData['existing_images'])) {
                foreach ($rowData['existing_images'] as $existingName) {
                    if ($existingName) {
                        Simage::create(['socmed_id' => $newSocmed->id, 'image' => $existingName]);
                    }
                }
            }

            foreach ($rowData['instations'] as $instName) {
                SInstation::create(['socmed_id' => $newSocmed->id, 'name' => $instName]);
            }

            if (!$firstSocmed) $firstSocmed = $newSocmed;
        }

        if ($bundleToUpdate) {
            $bundleToUpdate->update(['socmed_id' => $firstSocmed->id]);
        }

        ActivityLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'edit',
            'document_type'  => 'medsos',
            'document_label' => $firstSocmed->socmed_account,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            $response = [
                'success' => true,
                'message' => 'Lampiran Media Sosial berhasil diperbarui.',
                'uuid'    => $firstSocmed->uuid,
            ];
            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.social-media.download-pdf', $firstSocmed->uuid);
            }
            return response()->json($response);
        }

        return redirect()->route('documents.index')->with('success', 'Lampiran Media Sosial berhasil diperbarui.');
    }

    /** Hapus Lampiran Media Sosial. */
    public function destroy(Socmed $socmed)
    {
        $label = $socmed->socmed_account;

        $groupRows = $socmed->group_uuid
            ? Socmed::where('group_uuid', $socmed->group_uuid)->with('s_images')->get()
            : collect([$socmed->load('s_images')]);

        foreach ($groupRows as $row) {
            foreach ($row->s_images as $img) {
                Storage::disk('public')->delete('assets/socmed-images/' . $img->image);
            }
            $row->s_images()->delete();
            $row->s_instations()->delete();
            $row->delete();
        }

        ActivityLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'delete',
            'document_type'  => 'medsos',
            'document_label' => $label,
        ]);

        return redirect()->route('documents.index')->with('success_delete', 'Lampiran Media Sosial berhasil dihapus.');
    }
}
