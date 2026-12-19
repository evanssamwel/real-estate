<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Property;
use App\Message;

class ExportController extends Controller
{
    public function properties()
    {
        $filename = 'estatevista-properties-' . date('Y-m-d') . '.csv';
        $properties = Property::with('user')->latest()->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($properties) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, [
                'ID', 'Title', 'Type', 'Purpose', 'Price ($)', 'Price / SqFt ($)',
                'Bedrooms', 'Bathrooms', 'Area (SqFt)', 'City', 'Address',
                'Featured', 'Advisor', 'Created At'
            ]);

            foreach ($properties as $p) {
                $ppsqft = $p->area > 0 ? round($p->price / $p->area, 2) : '';
                fputcsv($out, [
                    $p->id,
                    $p->title,
                    ucfirst($p->type),
                    ucfirst($p->purpose),
                    $p->price,
                    $ppsqft,
                    $p->bedroom,
                    $p->bathroom,
                    $p->area,
                    $p->city,
                    $p->address,
                    $p->featured ? 'Yes' : 'No',
                    $p->user ? $p->user->name : '',
                    $p->created_at ? $p->created_at->toDateTimeString() : '',
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function messages()
    {
        $filename = 'estatevista-inquiries-' . date('Y-m-d') . '.csv';
        $messages = Message::latest()->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($messages) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Message', 'Status', 'Received At']);

            foreach ($messages as $m) {
                fputcsv($out, [
                    $m->id,
                    $m->name,
                    $m->email,
                    $m->phone,
                    $m->message,
                    $m->status ? 'Read' : 'Unread',
                    $m->created_at ? $m->created_at->toDateTimeString() : '',
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
