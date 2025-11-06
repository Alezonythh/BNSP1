<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function home()
    {
        $classes = config('bus.classes');
        return view('home', compact('classes'));
    }

    public function classes()
    {
        $classes = config('bus.classes');
        return view('bus_classes', compact('classes'));
    }

    public function prices()
    {
        $classes = config('bus.classes');
        return view('prices', compact('classes'));
    }

    public function create()
    {
        $classes = config('bus.classes');
        return view('tickets.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $classKeys = collect(config('bus.classes'))->pluck('key')->all();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'ktp' => ['required', 'digits:16'],
            'no_hp' => ['required', 'regex:/^[0-9]{9,15}$/'],
            'kelas' => ['required', Rule::in($classKeys)],
            'tanggal' => ['required', 'date_format:d/m/Y'],
            'jml_penumpang' => ['required', 'integer', 'min:1', 'max:5'],
            'jml_lansia' => ['required', 'integer', 'min:0'],
        ]);

        // Ensure lansia <= penumpang
        $request->validate([
            'jml_lansia' => ['lte:jml_penumpang']
        ], [
            'jml_lansia.lte' => 'Jumlah lansia tidak boleh melebihi jumlah penumpang.'
        ]);

        $class = collect(config('bus.classes'))->firstWhere('key', $validated['kelas']);
        $price = Arr::get($class, 'price', 0);

        $passengers = (int) $validated['jml_penumpang'];
        $seniors = (int) $validated['jml_lansia'];

        $total = $passengers * $price;
        $discount = (int) round($seniors * (0.10 * $price));
        $pay = $total - $discount;

        $date = Carbon::createFromFormat('d/m/Y', $validated['tanggal'])->startOfDay();

        $ticket = Ticket::create([
            'nama' => $validated['nama'],
            'ktp' => $validated['ktp'],
            'no_hp' => $validated['no_hp'],
            'kelas' => $validated['kelas'],
            'tanggal' => $date,
            'jml_penumpang' => $passengers,
            'jml_lansia' => $seniors,
            'harga' => $price,
            'total' => $total,
            'potongan' => $discount,
            'total_bayar' => $pay,
        ]);

        return redirect()->route('tickets.show', $ticket);
    }

    public function show(Ticket $ticket)
    {
        $class = collect(config('bus.classes'))->firstWhere('key', $ticket->kelas);
        return view('tickets.show', compact('ticket', 'class'));
    }

    public function rekap()
    {
        $tickets = Ticket::orderByDesc('created_at')->paginate(10);
        $classes = collect(config('bus.classes'))
            ->keyBy('key')
            ->map(fn($c) => $c['name'])
            ->all();
        return view('tickets.index', compact('tickets', 'classes'));
    }
}
