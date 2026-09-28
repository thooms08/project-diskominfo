<?php

namespace App\Http\Controllers;

use App\Models\RecomendationInstation;
use App\Models\Dear;
use App\Models\Issue;
use App\Models\Recomendation;
use App\Models\RecomendationComunication;
use App\Models\Socmed;
use App\Models\SocmedInstation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;

class DocumentController extends Controller
{
    /**
     * Halaman daftar penerbitan dokumen.
     */
    public function index()
    {
        $recomendations = Recomendation::latest()->get();

        return view('dashboard.document.index', compact('recomendations'));
    }

    /**
     * Halaman form Surat Rekomendasi.
     */
    public function rekomendasi()
    {
        return view('dashboard.document.action.rekomendasi');
    }

    /**
     * Simpan Surat Rekomendasi beserta relasi dears, issues, dan recomendation_instations.
     */
    public function storeRekomendasi(Request $request)
    {
        $request->validate([
            'reference_number'               => 'required|string|max:255',
            'domination'                     => 'required|string',
            'conclusion'                     => 'required|string',
            'dears'                          => 'required|array|min:1',
            'dears.*'                        => 'required|string|max:255',
            'comunications'                  => 'required|array|min:1',
            'comunications.*'                => 'required|string',
            'issues'                         => 'required|array|min:1',
            'issues.*.category'              => 'required|string|max:255',
            'issues.*.main_topic'            => 'required|string',
            'issues.*.number_of_complaints'  => 'required|integer|min:1',
            'issues.*.source'                => 'required|in:instagram,facebook,tiktok,youtube,X,linkind,threads',
            'issues.*.recomendation_instations'      => 'required|array|min:1',
            'issues.*.recomendation_instations.*'    => 'required|string|max:255',
        ], [
            'reference_number.required'              => 'Nomor surat wajib diisi.',
            'domination.required'                    => 'Kolom dominasi wajib diisi.',
            'conclusion.required'                    => 'Kesimpulan dan penutup wajib diisi.',
            'dears.required'                         => 'Minimal satu penerima (Yang Terhormat) wajib diisi.',
            'dears.*.required'                       => 'Nama penerima tidak boleh kosong.',
            'comunications.required'                 => 'Minimal satu rekomendasi komunikasi wajib diisi.',
            'comunications.*.required'               => 'Isi rekomendasi komunikasi tidak boleh kosong.',
            'issues.required'                        => 'Minimal satu isu wajib diisi.',
            'issues.*.category.required'             => 'Kategori isu wajib diisi.',
            'issues.*.main_topic.required'           => 'Topik utama wajib diisi.',
            'issues.*.number_of_complaints.required' => 'Jumlah aduan wajib diisi.',
            'issues.*.number_of_complaints.min'      => 'Jumlah aduan minimal 1.',
            'issues.*.source.required'               => 'Sumber wajib dipilih.',
            'issues.*.recomendation_instations.required'             => 'Minimal satu instansi terkait wajib diisi.',
            'issues.*.recomendation_instations.*.required'           => 'Nama instansi tidak boleh kosong.',
        ]);

        // 1. Simpan data utama rekomendasi
        $recomendation = Recomendation::create([
            'reference_number' => $request->reference_number,
            'domination'       => $request->domination,
            'conclusion'       => $request->conclusion,
        ]);

        // 2. Simpan daftar "Yang Terhormat"
        foreach ($request->dears as $name) {
            Dear::create([
                'recomendation_id' => $recomendation->id,
                'name'             => $name,
            ]);
        }

        // 3. Simpan rekomendasi komunikasi (multiple)
        foreach ($request->comunications as $content) {
            RecomendationComunication::create([
                'recomendation_id' => $recomendation->id,
                'content'          => $content,
            ]);
        }

        // 4. Simpan isu-isu beserta instansi terkait
        foreach ($request->issues as $issueData) {
            $issue = Issue::create([
                'recomendation_id'     => $recomendation->id,
                'category'             => $issueData['category'],
                'main_topic'           => $issueData['main_topic'],
                'number_of_complaints' => $issueData['number_of_complaints'],
                'source'               => $issueData['source'],
            ]);

            foreach ($issueData['recomendation_instations'] as $agencyName) {
                RecomendationInstation::create([
                    'issue_id' => $issue->id,
                    'name'     => $agencyName,
                ]);
            }
        }

        // Jika request AJAX, kembalikan JSON dengan uuid dan url download PDF
        if ($request->ajax() || $request->wantsJson()) {
            $response = [
                'success' => true,
                'message' => 'Surat Rekomendasi berhasil disimpan.',
                'uuid'    => $recomendation->uuid,
            ];

            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.recommendation.download-pdf', $recomendation->uuid);
            }

            return response()->json($response);
        }

        // Default: simpan saja, kembali ke daftar dokumen
        return redirect()
            ->route('documents.index')
            ->with('success', 'Surat Rekomendasi berhasil disimpan.');
    }

    /**
     * Download Surat Rekomendasi sebagai PDF menggunakan mPDF.
     */
    public function downloadPdfRekomendasi(Recomendation $recomendation)
    {
        $recomendation->load(['dears', 'issues.recomendation_instations', 'comunications']);

        $html = view('dashboard.document.generate.pdf-rekomendasi', compact('recomendation'))->render();

        $mpdf = new Mpdf([
            'mode'              => 'utf-8',
            'format'            => 'A4',
            'orientation'       => 'P',
            'margin_top'        => 5,      // mm — setara 0.5cm
            'margin_right'      => 15,     // mm — setara 1.5cm
            'margin_bottom'     => 21,     // mm — setara 2.08cm
            'margin_left'       => 17.5,   // mm — setara 1.75cm
            'margin_header'     => 0,
            'margin_footer'     => 0,
            'default_font'      => 'dejavusans',
            'default_font_size' => 11,
            'tempDir'           => storage_path('app/mpdf-tmp'),
        ]);

        // Izinkan akses ke file lokal (gambar di public/)
        $mpdf->setBasePath(public_path());

        $mpdf->WriteHTML($html);

        $filename = 'Surat-Rekomendasi-' . str_replace(['/', '\\', ' '], '-', $recomendation->reference_number) . '.pdf';

        return response(
            $mpdf->Output($filename, \Mpdf\Output\Destination::STRING_RETURN),
            200,
            [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    /**
     * Halaman form edit Surat Rekomendasi, populate dari data DB.
     */
    public function editRekomendasi(Recomendation $recomendation)
    {
        $recomendation->load(['dears', 'issues.recomendation_instations', 'comunications']);

        return view('dashboard.document.action.rekomendasi', compact('recomendation'));
    }

    /**
     * Update Surat Rekomendasi beserta relasi dears, issues, dan recomendation_instations.
     */
    public function updateRekomendasi(Request $request, Recomendation $recomendation)
    {
        $request->validate([
            'reference_number'               => 'required|string|max:255',
            'domination'                     => 'required|string',
            'conclusion'                     => 'required|string',
            'dears'                          => 'required|array|min:1',
            'dears.*'                        => 'required|string|max:255',
            'comunications'                  => 'required|array|min:1',
            'comunications.*'                => 'required|string',
            'issues'                         => 'required|array|min:1',
            'issues.*.category'              => 'required|string|max:255',
            'issues.*.main_topic'            => 'required|string',
            'issues.*.number_of_complaints'  => 'required|integer|min:1',
            'issues.*.source'                => 'required|in:instagram,facebook,tiktok,youtube,X,linkind,threads',
            'issues.*.recomendation_instations'              => 'required|array|min:1',
            'issues.*.recomendation_instations.*'            => 'required|string|max:255',
        ], [
            'reference_number.required'              => 'Nomor surat wajib diisi.',
            'domination.required'                    => 'Kolom dominasi wajib diisi.',
            'conclusion.required'                    => 'Kesimpulan dan penutup wajib diisi.',
            'dears.required'                         => 'Minimal satu penerima (Yang Terhormat) wajib diisi.',
            'dears.*.required'                       => 'Nama penerima tidak boleh kosong.',
            'comunications.required'                 => 'Minimal satu rekomendasi komunikasi wajib diisi.',
            'comunications.*.required'               => 'Isi rekomendasi komunikasi tidak boleh kosong.',
            'issues.required'                        => 'Minimal satu isu wajib diisi.',
            'issues.*.category.required'             => 'Kategori isu wajib diisi.',
            'issues.*.main_topic.required'           => 'Topik utama wajib diisi.',
            'issues.*.number_of_complaints.required' => 'Jumlah aduan wajib diisi.',
            'issues.*.number_of_complaints.min'      => 'Jumlah aduan minimal 1.',
            'issues.*.source.required'               => 'Sumber wajib dipilih.',
            'issues.*.recomendation_instations.required'             => 'Minimal satu instansi terkait wajib diisi.',
            'issues.*.recomendation_instations.*.required'           => 'Nama instansi tidak boleh kosong.',
        ]);

        // Update data utama
        $recomendation->update([
            'reference_number' => $request->reference_number,
            'domination'       => $request->domination,
            'conclusion'       => $request->conclusion,
        ]);

        // Hapus relasi lama lalu buat ulang
        $recomendation->dears()->delete();
        foreach ($request->dears as $name) {
            Dear::create(['recomendation_id' => $recomendation->id, 'name' => $name]);
        }

        $recomendation->comunications()->delete();
        foreach ($request->comunications as $content) {
            RecomendationComunication::create(['recomendation_id' => $recomendation->id, 'content' => $content]);
        }

        foreach ($recomendation->issues as $issue) {
            $issue->recomendation_instations()->delete();
        }
        $recomendation->issues()->delete();
        foreach ($request->issues as $issueData) {
            $issue = Issue::create([
                'recomendation_id'     => $recomendation->id,
                'category'             => $issueData['category'],
                'main_topic'           => $issueData['main_topic'],
                'number_of_complaints' => $issueData['number_of_complaints'],
                'source'               => $issueData['source'],
            ]);
            foreach ($issueData['recomendation_instations'] as $agencyName) {
                RecomendationInstation::create(['issue_id' => $issue->id, 'name' => $agencyName]);
            }
        }

        // Jika request AJAX, kembalikan JSON dengan uuid dan url download PDF
        if ($request->ajax() || $request->wantsJson()) {
            $response = [
                'success' => true,
                'message' => 'Surat Rekomendasi berhasil diperbarui.',
                'uuid'    => $recomendation->uuid,
            ];

            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.recommendation.download-pdf', $recomendation->uuid);
            }

            return response()->json($response);
        }

        return redirect()
            ->route('documents.index')
            ->with('success', 'Surat Rekomendasi berhasil diperbarui.');
    }

    /**
     * Hapus Surat Rekomendasi beserta seluruh relasi terkait.
     */
    public function destroyRekomendasi(Recomendation $recomendation)
    {
        // Hapus recomendation_instations via issues
        foreach ($recomendation->issues as $issue) {
            $issue->recomendation_instations()->delete();
        }
        $recomendation->issues()->delete();
        $recomendation->dears()->delete();
        $recomendation->comunications()->delete();
        $recomendation->delete();

        return redirect()
            ->route('documents.index')
            ->with('success_delete', 'Surat Rekomendasi berhasil dihapus.');
    }

    /**
     * Halaman form Lampiran Media Sosial.
     */
    public function medsos()
    {
        return view('dashboard.document.action.medsos');
    }

    /**
     * Simpan Lampiran Media Sosial beserta gambar dan instansi terkait.
     * Karena satu lampiran bisa berisi beberapa baris (rows), setiap baris
     * menjadi record Socmed tersendiri, lalu instansi tiap baris disimpan
     * ke socmed_instations.
     *
     * Catatan: untuk sederhananya, kita simpan semua rows dalam satu "sesi"
     * dengan mengambil record Socmed pertama sebagai parent untuk PDF.
     */
    public function storeMedsos(Request $request)
    {
        $request->validate([
            'rows'                       => 'required|array|min:1',
            'rows.*.socmed_account'      => 'required|string|max:255',
            'rows.*.image'               => 'required|image|mimes:jpeg,png,webp|max:2048',
            'rows.*.news'                => 'required|string',
            'rows.*.instations'          => 'required|array|min:1',
            'rows.*.instations.*'        => 'required|string|max:255',
        ], [
            'rows.required'                  => 'Minimal satu baris data wajib diisi.',
            'rows.*.socmed_account.required' => 'Akun medsos wajib diisi.',
            'rows.*.image.required'          => 'Gambar wajib diunggah.',
            'rows.*.image.image'             => 'File harus berupa gambar.',
            'rows.*.image.mimes'             => 'Format gambar harus JPG, PNG, atau WEBP.',
            'rows.*.image.max'               => 'Ukuran gambar maksimal 2 MB.',
            'rows.*.news.required'           => 'Isi berita wajib diisi.',
            'rows.*.instations.required'     => 'Minimal satu instansi wajib diisi.',
            'rows.*.instations.*.required'   => 'Nama instansi tidak boleh kosong.',
        ]);

        // Pastikan direktori penyimpanan tersedia
        Storage::makeDirectory('assets/socmed-images');

        $firstSocmed = null;

        foreach ($request->rows as $rowData) {
            // Simpan gambar
            $imageFile = $rowData['image'] ?? null;
            $imageName = null;
            if ($imageFile) {
                $imageName = uniqid('socmed_', true) . '.' . $imageFile->getClientOriginalExtension();
                $imageFile->storeAs('assets/socmed-images', $imageName);
            }

            // Simpan record Socmed
            $socmed = Socmed::create([
                'socmed_account' => $rowData['socmed_account'],
                'image'          => $imageName,
                'news'           => $rowData['news'],
            ]);

            // Simpan instansi
            foreach ($rowData['instations'] as $instName) {
                SocmedInstation::create([
                    'socmed_id' => $socmed->id,
                    'name'      => $instName,
                ]);
            }

            if (!$firstSocmed) {
                $firstSocmed = $socmed;
            }
        }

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

        return redirect()
            ->route('documents.index')
            ->with('success', 'Lampiran Media Sosial berhasil disimpan.');
    }

    /**
     * Download Lampiran Media Sosial sebagai PDF menggunakan mPDF.
     * Satu dokumen PDF menggabungkan semua baris dalam session yang sama
     * (dikelompokkan berdasarkan created_at yang berdekatan dengan $socmed pertama).
     */
    public function downloadPdfMedsos(Socmed $socmed)
    {
        $socmed->load('socmed_instations');

        // Kumpulkan semua Socmed yang dibuat dalam sesi yang sama
        // (dalam rentang 10 detik dari record $socmed, atau hanya $socmed itu sendiri jika single)
        $allRows = Socmed::where('created_at', '>=', $socmed->created_at->subSeconds(10))
            ->where('created_at', '<=', $socmed->created_at->addSeconds(10))
            ->orderBy('id')
            ->with('socmed_instations')
            ->get();

        // Susun array rows untuk view
        $rows = $allRows->map(function ($row) {
            $imagePath = null;
            if ($row->image) {
                $storagePath = storage_path('app/assets/socmed-images/' . $row->image);
                if (file_exists($storagePath)) {
                    $imagePath = $storagePath;
                }
            }
            return [
                'socmed_account' => $row->socmed_account,
                'news'           => $row->news,
                'image_path'     => $imagePath,
                'instations'     => $row->socmed_instations->pluck('name')->toArray(),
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

    /**
     * Halaman form edit Lampiran Media Sosial.
     */
    public function editMedsos(Socmed $socmed)
    {
        $socmed->load('socmed_instations');
        return view('dashboard.document.action.medsos', compact('socmed'));
    }

    /**
     * Update Lampiran Media Sosial.
     */
    public function updateMedsos(Request $request, Socmed $socmed)
    {
        $imageRule = $socmed->image ? 'nullable|image|mimes:jpeg,png,webp|max:2048' : 'required|image|mimes:jpeg,png,webp|max:2048';

        $request->validate([
            'rows'                       => 'required|array|min:1',
            'rows.*.socmed_account'      => 'required|string|max:255',
            'rows.*.image'               => $imageRule,
            'rows.*.news'                => 'required|string',
            'rows.*.instations'          => 'required|array|min:1',
            'rows.*.instations.*'        => 'required|string|max:255',
        ], [
            'rows.required'                  => 'Minimal satu baris data wajib diisi.',
            'rows.*.socmed_account.required' => 'Akun medsos wajib diisi.',
            'rows.*.image.required'          => 'Gambar wajib diunggah.',
            'rows.*.image.image'             => 'File harus berupa gambar.',
            'rows.*.image.mimes'             => 'Format gambar harus JPG, PNG, atau WEBP.',
            'rows.*.image.max'               => 'Ukuran gambar maksimal 2 MB.',
            'rows.*.news.required'           => 'Isi berita wajib diisi.',
            'rows.*.instations.required'     => 'Minimal satu instansi wajib diisi.',
            'rows.*.instations.*.required'   => 'Nama instansi tidak boleh kosong.',
        ]);

        // Ambil baris pertama (edit mode hanya update satu record)
        $rowData = $request->rows[0];

        // Update gambar jika ada file baru
        $imageName = $socmed->image;
        if (!empty($rowData['image'])) {
            // Hapus gambar lama
            if ($imageName) {
                Storage::delete('assets/socmed-images/' . $imageName);
            }
            $imageName = uniqid('socmed_', true) . '.' . $rowData['image']->getClientOriginalExtension();
            $rowData['image']->storeAs('assets/socmed-images', $imageName);
        } elseif (!empty($rowData['existing_image'])) {
            $imageName = $rowData['existing_image'];
        }

        $socmed->update([
            'socmed_account' => $rowData['socmed_account'],
            'image'          => $imageName,
            'news'           => $rowData['news'],
        ]);

        // Hapus instansi lama, buat ulang
        $socmed->socmed_instations()->delete();
        foreach ($rowData['instations'] as $instName) {
            SocmedInstation::create([
                'socmed_id' => $socmed->id,
                'name'      => $instName,
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            $response = [
                'success' => true,
                'message' => 'Lampiran Media Sosial berhasil diperbarui.',
                'uuid'    => $socmed->uuid,
            ];

            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.social-media.download-pdf', $socmed->uuid);
            }

            return response()->json($response);
        }

        return redirect()
            ->route('documents.index')
            ->with('success', 'Lampiran Media Sosial berhasil diperbarui.');
    }

    /**
     * Hapus Lampiran Media Sosial beserta gambar dan instansi terkait.
     */
    public function destroyMedsos(Socmed $socmed)
    {
        // Hapus gambar dari storage
        if ($socmed->image) {
            Storage::delete('assets/socmed-images/' . $socmed->image);
        }

        $socmed->socmed_instations()->delete();
        $socmed->delete();

        return redirect()
            ->route('documents.index')
            ->with('success_delete', 'Lampiran Media Sosial berhasil dihapus.');
    }

    /**
     * Halaman form Lampiran Koran.
     */
    public function koran()
    {
        return view('dashboard.document.action.koran');
    }
}
