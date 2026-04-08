<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ViaggiController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function destinazioni()
    {
        $viaggi = [
            [
                'titolo' => 'Viaggio a Parigi',
                'slug' => 'parigi',
                'durata' => '5 giorni',
                'prezzo' => 899,
                'descrizione' => "Scopri la città dell'amore"
            ],
            [
                'titolo' => 'Viaggio a Tokyo',
                'slug' => 'tokyo',
                'durata' => '7 giorni',
                'prezzo' => 1499,
                'descrizione' => 'Tradizione e tecnologia'
            ],
            [
                'titolo' => 'Viaggio a New York',
                'slug' => 'new-york',
                'durata' => '6 giorni',
                'prezzo' => 1299,
                'descrizione' => 'La città che non dorme mai'
            ]
        ];

        return view('viaggi', ['viaggi' => $viaggi]);
    }

    public function show($slug)
    {
        $viaggi = [
            [
                'titolo' => 'Viaggio a Parigi',
                'slug' => 'parigi',
                'durata' => '5 giorni',
                'prezzo' => 899,
                'descrizione' => 'Scopri la città dell\'amore'
            ],
            [
                'titolo' => 'Viaggio a Tokyo',
                'slug' => 'tokyo',
                'durata' => '7 giorni',
                'prezzo' => 1499,
                'descrizione' => 'Tradizione e tecnologia'
            ],
            [
                'titolo' => 'Viaggio a New York',
                'slug' => 'new-york',
                'durata' => '6 giorni',
                'prezzo' => 1299,
                'descrizione' => 'La città che non dorme mai'
            ]
        ];

        $viaggio = null;

        foreach ($viaggi as $v) {
            if ($v['slug'] === $slug) {
                $viaggio = $v;
                break;
            }
        }

        if ($viaggio === null) {
            abort(404);
        }
        return view('viaggi', ['viaggi' => $viaggi]);
    }
    public function contact()
    {
        return view('contatti');
    }
    public function send(Request $request)

    {
        $request->validate([
            "firstname" => ['string', 'min:3', 'max:50'],
            "lastname" => ['string', 'min:3', 'max:50'],
            "email" => ['email'],
            "body"  => ['min:10'],
            "telefono" => ['numeric', 'min:6'],
        ]);

        $data = [
            "firstname" => strtolower($request->input('firstname')),
            "lastname" => strtolower($request->input('lastname')), 
            "email" => $request->input('email'),
            "body" => $request->input('body'),
            "telefono" => $request->input('telefono'),
        ];


        dd($data);
    }
}
