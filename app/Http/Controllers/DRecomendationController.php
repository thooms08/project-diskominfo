<?php

namespace App\Http\Controllers;

use App\Models\Recomendation;
use App\Models\Dear;
use App\Models\Issue;
use App\Models\RComunication;
use App\Models\RInstation;
use App\Models\DocumentBundle;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class DRecomendationController extends Controller
{

    public function create(Request $request)
    {
        $bundleUuid = $request->query('bundle_uuid');
        $bundle     = $bundleUuid ? DocumentBundle::with(['socmed', 'newspaper'])->where('uuid', $bundleUuid)->first() : null;

        return view('dashboard.document.action.rekomendasi', [
            'bundleUuid'  => $bundleUuid,
            'bundle'      => $bundle,
            'bundleSocmed'     => $bundle?->socmed,
            'bundleNewspaper'  => $bundle?->newspaper,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'reference_number'              => 'required|string|max:255',
            'letter_date'                   => 'required|date',
            'domination'                    => 'required|string',
            'conclusion'                    => 'required|string',
            'dears'                         => 'required|array|min:1',
            'dears.*'                       => 'required|string|max:255',
            'comunications'                 => 'required|array|min:1',
            'comunications.*'               => 'required|string',
            'issues'                        => 'required|array|min:1',
            'issues.*.category'             => 'required|string|max:255',
            'issues.*.main_topic'           => 'required|string',
            'issues.*.number_of_complaints' => 'required|integer|min:1',
            'issues.*.source'               => 'required|in:instagram,facebook,tiktok,youtube,X,linkind,threads',
            'issues.*.r_instations'         => 'required|array|min:1',
            'issues.*.r_instations.*'       => 'required|string|max:255',
        ], [
            'reference_number.required'              => 'Nomor surat wajib diisi.',
            'letter_date.required'                   => 'Tanggal surat wajib diisi.',
            'letter_date.date'                       => 'Format tanggal surat tidak valid.',
            'domination.required'                    => 'Kolom dominasi wajib diisi.',
            'conclusion.required'                    => 'Kesimpulan dan penutup wajib diisi.',
            'dears.required'                         => 'Minimal satu penerima wajib diisi.',
            'dears.*.required'                       => 'Nama penerima tidak boleh kosong.',
            'comunications.required'                 => 'Minimal satu rekomendasi komunikasi wajib diisi.',
            'comunications.*.required'               => 'Isi rekomendasi komunikasi tidak boleh kosong.',
            'issues.required'                        => 'Minimal satu isu wajib diisi.',
            'issues.*.category.required'             => 'Kategori isu wajib diisi.',
            'issues.*.main_topic.required'           => 'Topik utama wajib diisi.',
            'issues.*.number_of_complaints.required' => 'Jumlah aduan wajib diisi.',
            'issues.*.number_of_complaints.min'      => 'Jumlah aduan minimal 1.',
            'issues.*.source.required'               => 'Sumber wajib dipilih.',
            'issues.*.r_instations.required'         => 'Minimal satu instansi terkait wajib diisi.',
            'issues.*.r_instations.*.required'       => 'Nama instansi tidak boleh kosong.',
        ]);

        $recomendation = Recomendation::create([
            'reference_number' => $request->reference_number,
            'letter_date'      => $request->letter_date,
            'domination'       => $request->domination,
            'conclusion'       => $request->conclusion,
        ]);

        foreach ($request->dears as $name) {
            Dear::create(['recomendation_id' => $recomendation->id, 'name' => $name]);
        }

        foreach ($request->comunications as $content) {
            RComunication::create(['recomendation_id' => $recomendation->id, 'content' => $content]);
        }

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

        $bundleUuid = $request->input('bundle_uuid');
        if ($bundleUuid) {
            $existingBundle = DocumentBundle::where('uuid', $bundleUuid)->first();
            if ($existingBundle) {
                $existingBundle->update(['recomendation_id' => $recomendation->id]);
            } else {
                DocumentBundle::create(['recomendation_id' => $recomendation->id]);
            }
        } else {
            DocumentBundle::create(['recomendation_id' => $recomendation->id]);
        }

        ActivityLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'create',
            'document_type'  => 'rekomendasi',
            'document_label' => $recomendation->reference_number,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            $bundle = DocumentBundle::where('recomendation_id', $recomendation->id)->first();
            $response = [
                'success'    => true,
                'message'    => 'Surat Rekomendasi berhasil disimpan.',
                'uuid'       => $recomendation->uuid,
                'edit_url'   => route('documents.recommendation.edit', $recomendation->uuid),
                'bundle_uuid'=> $bundle?->uuid,
            ];
            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.recommendation.download-pdf', $recomendation->uuid);
            }
            return response()->json($response);
        }

        return redirect()->route('documents.recommendation.edit', $recomendation->uuid)
            ->with('success', 'Surat Rekomendasi berhasil disimpan.');
    }

    public function downloadPdf(Recomendation $recomendation)
    {
        $recomendation->load(['dears', 'issues.r_instations', 'comunications']);

        $html = view('dashboard.document.generate.pdf-rekomendasi', compact('recomendation'))->render();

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

    public function edit(Recomendation $recomendation)
    {
        $recomendation->load(['dears', 'issues.r_instations', 'comunications']);

        $bundle = DocumentBundle::with(['socmed', 'newspaper'])
            ->where('recomendation_id', $recomendation->id)
            ->first();

        return view('dashboard.document.action.rekomendasi', [
            'recomendation'    => $recomendation,
            'bundleUuid'       => $bundle?->uuid,
            'bundle'           => $bundle,
            'bundleSocmed'     => $bundle?->socmed,
            'bundleNewspaper'  => $bundle?->newspaper,
        ]);
    }

    public function update(Request $request, Recomendation $recomendation)
    {
        $request->validate([
            'reference_number'              => 'required|string|max:255',
            'letter_date'                   => 'required|date',
            'domination'                    => 'required|string',
            'conclusion'                    => 'required|string',
            'dears'                         => 'required|array|min:1',
            'dears.*'                       => 'required|string|max:255',
            'comunications'                 => 'required|array|min:1',
            'comunications.*'               => 'required|string',
            'issues'                        => 'required|array|min:1',
            'issues.*.category'             => 'required|string|max:255',
            'issues.*.main_topic'           => 'required|string',
            'issues.*.number_of_complaints' => 'required|integer|min:1',
            'issues.*.source'               => 'required|in:instagram,facebook,tiktok,youtube,X,linkind,threads',
            'issues.*.r_instations'         => 'required|array|min:1',
            'issues.*.r_instations.*'       => 'required|string|max:255',
        ], [
            'reference_number.required'              => 'Nomor surat wajib diisi.',
            'letter_date.required'                   => 'Tanggal surat wajib diisi.',
            'letter_date.date'                       => 'Format tanggal surat tidak valid.',
            'domination.required'                    => 'Kolom dominasi wajib diisi.',
            'conclusion.required'                    => 'Kesimpulan dan penutup wajib diisi.',
            'dears.required'                         => 'Minimal satu penerima wajib diisi.',
            'dears.*.required'                       => 'Nama penerima tidak boleh kosong.',
            'comunications.required'                 => 'Minimal satu rekomendasi komunikasi wajib diisi.',
            'comunications.*.required'               => 'Isi rekomendasi komunikasi tidak boleh kosong.',
            'issues.required'                        => 'Minimal satu isu wajib diisi.',
            'issues.*.category.required'             => 'Kategori isu wajib diisi.',
            'issues.*.main_topic.required'           => 'Topik utama wajib diisi.',
            'issues.*.number_of_complaints.required' => 'Jumlah aduan wajib diisi.',
            'issues.*.number_of_complaints.min'      => 'Jumlah aduan minimal 1.',
            'issues.*.source.required'               => 'Sumber wajib dipilih.',
            'issues.*.r_instations.required'         => 'Minimal satu instansi terkait wajib diisi.',
            'issues.*.r_instations.*.required'       => 'Nama instansi tidak boleh kosong.',
        ]);

        $recomendation->update([
            'reference_number' => $request->reference_number,
            'letter_date'      => $request->letter_date,
            'domination'       => $request->domination,
            'conclusion'       => $request->conclusion,
        ]);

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

        ActivityLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'edit',
            'document_type'  => 'rekomendasi',
            'document_label' => $recomendation->reference_number,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            $bundle = DocumentBundle::where('recomendation_id', $recomendation->id)->first();
            $response = [
                'success'    => true,
                'message'    => 'Surat Rekomendasi berhasil diperbarui.',
                'uuid'       => $recomendation->uuid,
                'edit_url'   => route('documents.recommendation.edit', $recomendation->uuid),
                'bundle_uuid'=> $bundle?->uuid,
            ];
            if ($request->input('_action') === 'print') {
                $response['download_url'] = route('documents.recommendation.download-pdf', $recomendation->uuid);
            }
            return response()->json($response);
        }

        return redirect()->route('documents.recommendation.edit', $recomendation->uuid)
            ->with('success', 'Surat Rekomendasi berhasil diperbarui.');
    }

    public function destroy(Recomendation $recomendation)
    {
        $label = $recomendation->reference_number;

        foreach ($recomendation->issues as $issue) {
            $issue->r_instations()->delete();
        }
        $recomendation->issues()->delete();
        $recomendation->dears()->delete();
        $recomendation->comunications()->delete();
        $recomendation->delete();

        ActivityLog::create([
            'user_id'        => Auth::id(),
            'action'         => 'delete',
            'document_type'  => 'rekomendasi',
            'document_label' => $label,
        ]);

        return redirect()->route('documents.index')->with('success_delete', 'Surat Rekomendasi berhasil dihapus.');
    }
}
