<?php

namespace App\Http\Controllers;

use App\Models\RInstation;
use App\Models\Dear;
use App\Models\Issue;
use App\Models\Recomendation;
use App\Models\RComunication;
use App\Models\Socmed;
use App\Models\SInstation;
use App\Models\Newspaper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Mpdf\Mpdf;

class DocumentController extends Controller
{
    /**
     * Halaman daftar penerbitan dokumen.
     */
    public function index()
    {
        $recomendations = Recomendation::latest()->get();

        // Medsos: ambil satu perwakilan per group_uuid
        $allSocmeds  = Socmed::orderBy('id')->get();
        $socmedHeads = $allSocmeds
            ->groupBy(fn($s) => $s->group_uuid ?? $s->uuid)
            ->map(fn($group) => $group->first())
            ->sortByDesc(fn($s) => $s->created_at)
            ->values();

        // Koran: ambil satu perwakilan per group_uuid
        $allNewspapers  = Newspaper::orderBy('id')->get();
        $newspaperHeads = $allNewspapers
            ->groupBy(fn($n) => $n->group_uuid ?? $n->uuid)
            ->map(fn($group) => $group->first())
            ->sortByDesc(fn($n) => $n->created_at)
            ->values();

        // Untuk stat card
        $socmeds    = $socmedHeads;
        $newspapers = $newspaperHeads;

        // Gabungkan semua dokumen
        $documents = collect();
        foreach ($recomendations as $rec) {
            $documents->push(['type' => 'rekomendasi', 'data' => $rec]);
        }
        foreach ($socmedHeads as $soc) {
            $documents->push(['type' => 'medsos', 'data' => $soc]);
        }
        foreach ($newspaperHeads as $news) {
            $documents->push(['type' => 'koran', 'data' => $news]);
        }

        $documents = $documents->sortByDesc(fn($d) => $d['data']->created_at)->values();

        return view('dashboard.document.index', compact('recomendations', 'socmeds', 'newspapers', 'documents'));
    }

    /**
     * Halaman form Surat Rekomendasi.
     */
    public function rekomendasi()
    {
        return view('dashboard.document.action.rekomendasi');
    }

    /**
     * Simpan Surat Rekomendasi beserta relasi dears, issues, dan r_instations.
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
            'issues.*.r_instations'      => 'required|array|min:1',
            'issues.*.r_instations.*'    => 'required|string|max:255',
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
            'issues.*.r_instations.required'             => 'Minimal satu instansi terkait wajib diisi.',
            'issues.*.r_instations.*.required'           => 'Nama instansi tidak boleh kosong.',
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
            RComunication::create([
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

            foreach ($issueData['r_instations'] as $agencyName) {
                RInstation::create([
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
        $recomendation->load(['dears', 'issues.r_instations', 'comunications']);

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
        $recomendation->load(['dears', 'issues.r_instations', 'comunications']);

        return view('dashboard.document.action.rekomendasi', compact('recomendation'));
    }

    /**
     * Update Surat Rekomendasi beserta relasi dears, issues, dan r_instations.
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
            'issues.*.r_instations'              => 'required|array|min:1',
            'issues.*.r_instations.*'            => 'required|string|max:255',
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
            'issues.*.r_instations.required'             => 'Minimal satu instansi terkait wajib diisi.',
            'issues.*.r_instations.*.required'           => 'Nama instansi tidak boleh kosong.',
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
            RComunication::create(['recomendation_id' => $recomendation->id, 'content' => $content]);
        }

        foreach ($recomendation->issues as $issue) {
            $issue->r_instations()->delete();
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
            foreach ($issueData['r_instations'] as $agencyName) {
                RInstation::create(['issue_id' => $issue->id, 'name' => $agencyName]);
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
        // Hapus r_instations via issues
        foreach ($recomendation->issues as $issue) {
            $issue->r_instations()->delete();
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
     * ke s_instations.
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

        // Satu group_uuid untuk seluruh baris dalam sesi ini
        $groupUuid   = (string) \Illuminate\Support\Str::uuid();
        $firstSocmed = null;

        foreach ($request->rows as $rowData) {
            // Simpan gambar
            $imageFile = $rowData['image'] ?? null;
            $imageName = null;
            if ($imageFile) {
                $imageName = uniqid('socmed_', true) . '.' . $imageFile->getClientOriginalExtension();
                $imageFile->storeAs('assets/socmed-images', $imageName);
            }

            // Simpan record Socmed — semua baris share group_uuid yang sama
            $socmed = Socmed::create([
                'group_uuid'     => $groupUuid,
                'socmed_account' => $rowData['socmed_account'],
                'image'          => $imageName,
                'news'           => $rowData['news'],
            ]);

            // Simpan instansi
            foreach ($rowData['instations'] as $instName) {
                SInstation::create([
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
        $socmed->load('s_instations');

        // Ambil semua baris dalam sesi yang sama berdasarkan group_uuid
        // Fallback ke hanya record $socmed sendiri jika group_uuid null (data lama)
        if ($socmed->group_uuid) {
            $allRows = Socmed::where('group_uuid', $socmed->group_uuid)
                ->orderBy('id')
                ->with('s_instations')
                ->get();
        } else {
            $allRows = collect([$socmed->load('s_instations')]);
        }

        // Susun array rows untuk view
        $rows = $allRows->map(function ($row) {
            $imagePath = null;
            if ($row->image) {
                // Laravel 11: disk 'local' menyimpan di storage/app/private/
                $storagePath = storage_path('app/private/assets/socmed-images/' . $row->image);
                if (file_exists($storagePath)) {
                    $imagePath = $storagePath;
                }
            }
            return [
                'socmed_account' => $row->socmed_account,
                'news'           => $row->news,
                'image_path'     => $imagePath,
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

    /**
     * Halaman form edit Lampiran Media Sosial.
     */
    public function editMedsos(Socmed $socmed)
    {
        $socmed->load('s_instations');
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
        $socmed->s_instations()->delete();
        foreach ($rowData['instations'] as $instName) {
            SInstation::create([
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
        // Ambil semua baris dalam grup yang sama
        $groupRows = $socmed->group_uuid
            ? Socmed::where('group_uuid', $socmed->group_uuid)->get()
            : collect([$socmed]);

        foreach ($groupRows as $row) {
            if ($row->image) {
                Storage::delete('assets/socmed-images/' . $row->image);
            }
            $row->s_instations()->delete();
            $row->delete();
        }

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

    /**
     * Simpan Lampiran Koran.
     */
    public function storeKoran(Request $request)
    {
        $request->validate([
            'rows'                  => 'required|array|min:1',
            'rows.*.media_name'     => 'required|string|max:255',
            'rows.*.image'          => 'required|image|mimes:jpeg,png,webp|max:2048',
            'rows.*.news'           => 'required|string',
        ], [
            'rows.required'                 => 'Minimal satu baris data wajib diisi.',
            'rows.*.media_name.required'    => 'Nama media wajib diisi.',
            'rows.*.image.required'         => 'Gambar wajib diunggah.',
            'rows.*.image.image'            => 'File harus berupa gambar.',
            'rows.*.image.mimes'            => 'Format gambar harus JPG, PNG, atau WEBP.',
            'rows.*.image.max'              => 'Ukuran gambar maksimal 2 MB.',
            'rows.*.news.required'          => 'Inti berita wajib diisi.',
        ]);

        Storage::makeDirectory('assets/newspaper-images');

        $groupUuid     = (string) Str::uuid();
        $firstNewspaper = null;

        foreach ($request->rows as $rowData) {
            $imageFile = $rowData['image'] ?? null;
            $imageName = null;
            if ($imageFile) {
                $imageName = uniqid('koran_', true) . '.' . $imageFile->getClientOriginalExtension();
                $imageFile->storeAs('assets/newspaper-images', $imageName);
            }

            $newspaper = Newspaper::create([
                'group_uuid' => $groupUuid,
                'media_name' => $rowData['media_name'],
                'image'      => $imageName,
                'news'       => $rowData['news'],
            ]);

            if (!$firstNewspaper) $firstNewspaper = $newspaper;
        }

        if ($request->ajax() || $request->wantsJson()) {
            $response = [
                'success' => true,
                'message' => 'Lampiran Koran berhasil disimpan.',
                'uuid'    => $firstNewspaper->uuid,
            ];
            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.newspaper.download-pdf', $firstNewspaper->uuid);
            }
            return response()->json($response);
        }

        return redirect()->route('documents.index')->with('success', 'Lampiran Koran berhasil disimpan.');
    }

    /**
     * Download Lampiran Koran sebagai PDF.
     */
    public function downloadPdfKoran(Newspaper $newspaper)
    {
        if ($newspaper->group_uuid) {
            $allRows = Newspaper::where('group_uuid', $newspaper->group_uuid)->orderBy('id')->get();
        } else {
            $allRows = collect([$newspaper]);
        }

        $rows = $allRows->map(function ($row) {
            $imagePath = null;
            if ($row->image) {
                $storagePath = storage_path('app/private/assets/newspaper-images/' . $row->image);
                if (file_exists($storagePath)) $imagePath = $storagePath;
            }
            return [
                'media_name' => $row->media_name,
                'news'       => $row->news,
                'image_path' => $imagePath,
            ];
        })->toArray();

        $html = view('dashboard.document.generate.pdf-koran', compact('newspaper', 'rows'))->render();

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

        $filename = 'Lampiran-Koran-' . $newspaper->created_at->format('d-m-Y') . '.pdf';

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
     * Halaman edit Lampiran Koran.
     */
    public function editKoran(Newspaper $newspaper)
    {
        return view('dashboard.document.action.koran', compact('newspaper'));
    }

    /**
     * Update Lampiran Koran.
     */
    public function updateKoran(Request $request, Newspaper $newspaper)
    {
        $imageRule = $newspaper->image
            ? 'nullable|image|mimes:jpeg,png,webp|max:2048'
            : 'required|image|mimes:jpeg,png,webp|max:2048';

        $request->validate([
            'rows'                  => 'required|array|min:1',
            'rows.*.media_name'     => 'required|string|max:255',
            'rows.*.image'          => $imageRule,
            'rows.*.news'           => 'required|string',
        ], [
            'rows.*.media_name.required' => 'Nama media wajib diisi.',
            'rows.*.image.required'      => 'Gambar wajib diunggah.',
            'rows.*.image.image'         => 'File harus berupa gambar.',
            'rows.*.image.mimes'         => 'Format gambar harus JPG, PNG, atau WEBP.',
            'rows.*.image.max'           => 'Ukuran gambar maksimal 2 MB.',
            'rows.*.news.required'       => 'Inti berita wajib diisi.',
        ]);

        $rowData   = $request->rows[0];
        $imageName = $newspaper->image;

        if (!empty($rowData['image'])) {
            if ($imageName) Storage::delete('assets/newspaper-images/' . $imageName);
            $imageName = uniqid('koran_', true) . '.' . $rowData['image']->getClientOriginalExtension();
            $rowData['image']->storeAs('assets/newspaper-images', $imageName);
        } elseif (!empty($rowData['existing_image'])) {
            $imageName = $rowData['existing_image'];
        }

        $newspaper->update([
            'media_name' => $rowData['media_name'],
            'image'      => $imageName,
            'news'       => $rowData['news'],
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            $response = [
                'success' => true,
                'message' => 'Lampiran Koran berhasil diperbarui.',
                'uuid'    => $newspaper->uuid,
            ];
            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.newspaper.download-pdf', $newspaper->uuid);
            }
            return response()->json($response);
        }

        return redirect()->route('documents.index')->with('success', 'Lampiran Koran berhasil diperbarui.');
    }

    /**
     * Hapus Lampiran Koran beserta gambar.
     */
    public function destroyKoran(Newspaper $newspaper)
    {
        $groupRows = $newspaper->group_uuid
            ? Newspaper::where('group_uuid', $newspaper->group_uuid)->get()
            : collect([$newspaper]);

        foreach ($groupRows as $row) {
            if ($row->image) Storage::delete('assets/newspaper-images/' . $row->image);
            $row->delete();
        }

        return redirect()->route('documents.index')->with('success_delete', 'Lampiran Koran berhasil dihapus.');
    }
}
