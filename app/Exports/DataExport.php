<?php

namespace App\Exports;

use App\Models\Client;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
class DataExport implements FromCollection, WithHeadings, WithMapping
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Client::with(['courses', 'consultations', 'researches']);

        if ($this->request->has('subscription_type')) {
            switch ($this->request->subscription_type) {
                case 'courses':
                    $query->has('courses');
                    break;
                case 'consultations':
                    $query->has('consultations');
                    break;
                case 'researches':
                    $query->has('researches');
                    break;
                default:
                    $query->where(function($q) {
                        $q->has('courses')
                          ->orHas('consultations')
                          ->orHas('researches');
                    });
            }
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Client Name',
            'Email',
            'Phone',
            'Subscribed Courses',
            'Subscribed Consultations',
            'Subscribed Researches'
        ];
    }

    public function map($client): array
    {
        return [
            $client->name,
            $client->email,
            $client->phone,
            $this->formatSubscriptions($client->courses),
            $this->formatSubscriptions($client->consultations),
            $this->formatSubscriptions($client->researches)
        ];
    }

    private function formatSubscriptions($items)
    {
        return $items->map(function($item) {
            return $item->title . ' (' . $item->pivot->created_at->format('Y-m-d H:i') . ')';
        })->join("\n");
    }
}
