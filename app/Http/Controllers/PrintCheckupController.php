<?php

namespace App\Http\Controllers;

use App\Models\Checkup;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Gate;

class PrintCheckupController extends Controller
{
    public function __invoke(Checkup $checkup)
    {
        if (!Gate::allows('print-recipe', [$checkup->recipe])) {
            abort(403);
            return;
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('checkup.print', [
            'checkup' => $checkup,
        ])->render());

        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();
        $dompdf->stream("checkup_{$checkup->id}.pdf");
    }
}
