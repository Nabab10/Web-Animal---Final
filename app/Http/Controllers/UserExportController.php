<?php
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class UserExportController extends Controller
{
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:excel,pdf'
        ]);

        $users = User::with('roles')->get();

        // 🔹 EXPORT EXCEL (CSV)
        if ($request->format === 'excel') {
            $filename = 'utilisateurs.csv';

            $headers = [
                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
            ];

            $callback = function () use ($users) {
                $file = fopen('php://output', 'w');

                fputcsv($file, ['Nom & Prénom', 'Rôle', 'Email', 'Téléphone']);

                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->nom.' '.$user->prenom,
                        $user->getRoleNames()->first(),
                        $user->email,
                        $user->telephone
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // 🔹 EXPORT PDF
        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('exports.users_pdf', compact('users'));
            return $pdf->download('utilisateurs.pdf');
        }
    }
}
