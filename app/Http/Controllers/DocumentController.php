<?php

namespace App\Http\Controllers;

use App\Models\Socmed;
use App\Models\Newspaper;
use App\Models\DocumentBundle;
use Illuminate\Http\Request;
use Mpdf\Mpdf;

class DocumentController extends Controller
{
   
    public function index()
    {
        $bundles = DocumentBundle::with(['recomendation', 'socmed', 'newspaper'])
            ->latest()
            ->get();

        $recomendations = $bundles->filter(fn($b) => $b->recomendation_id !== null);
        $socmeds        = $bundles->filter(fn($b) => $b->socmed_id !== null);
        $newspapers     = $bundles->filter(fn($b) => $b->newspaper_id !== null);

        // Hanya bundle yang punya minimal 1 dokumen (tidak semua FK null)
        $activeBundles  = $bundles->filter(
            fn($b) => $b->recomendation_id !== null
                   || $b->socmed_id !== null
                   || $b->newspaper_id !== null
        );

        return view('dashboard.document.index', compact('bundles', 'recomendations', 'socmeds', 'newspapers', 'activeBundles'));
    }

   
    public function downloadPdfAll(DocumentBundle $bundle)
    {
        $bundle->load([
            'recomendation.dears',
            'recomendation.issues.r_instations',
            'recomendation.issues.r_tittles.r_source',
            'recomendation.issues.comunications',
            'socmed',
            'newspaper',
        ]);

        $medsosRows = [];
        if ($bundle->socmed) {
            $allMedsos = $bundle->socmed->group_uuid
                ? Socmed::where('group_uuid', $bundle->socmed->group_uuid)
                    ->orderBy('id')
                    ->with('s_instations', 's_images')
                    ->get()
                : collect([$bundle->socmed->load('s_instations', 's_images')]);

            $medsosRows = $allMedsos->map(function ($row) {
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
        }

        $koranRows = [];
        if ($bundle->newspaper) {
            $allKoran = $bundle->newspaper->group_uuid
                ? Newspaper::where('group_uuid', $bundle->newspaper->group_uuid)
                    ->orderBy('id')
                    ->with('n_images')
                    ->get()
                : collect([$bundle->newspaper->load('n_images')]);

            $koranRows = $allKoran->map(function ($row) {
                $imagePaths = [];
                foreach ($row->n_images as $img) {
                    $p = storage_path('app/public/assets/newspaper-images/' . $img->image);
                    if (file_exists($p)) $imagePaths[] = $p;
                }
                return [
                    'media_name'  => $row->media_name,
                    'news'        => $row->news,
                    'image_paths' => $imagePaths,
                ];
            })->toArray();
        }

        $html = view('dashboard.document.generate.pdf-all', compact('bundle', 'medsosRows', 'koranRows'))->render();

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

        $filename = 'Surat-Siap-Jadi-' . now()->format('d-m-Y') . '.pdf';

        return response(
            $mpdf->Output($filename, \Mpdf\Output\Destination::STRING_RETURN),
            200,
            [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }
}
