<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Category;
use App\Http\Utils\URLUtils;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::all();
        return view('Offers.index', compact('offers'));
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return redirect()->back()->with('success', 'Offer deleted successfully.');
    }

    public function create()
    {
        //$categories = Category::all();
        return view('Offers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'discount' => 'required|integer|between:1,50',
            'boughtProdNeeded' => 'required|integer|gt:0',
            
        ]);
        

        $offer = Offer::create([
            'discount' => $request->discount,
            'boughtProdNeeded' => $request->boughtProdNeeded,
        ]);

        // Asignar la categoría seleccionada a la oferta
        
        //$offer->categories()->attach($category->id);

        return redirect()->route('Offers.index')->with('success', 'Offer created successfully.');
    }


    public function edit(Offer $offer)
    {
        return view('Offers.edit', compact('offer'));
    }

    public function update(Request $request, Offer $offer)
    {
        $request->validate([
            'discount' => 'required|integer|between:1,50',
            'boughtProdNeeded' => 'required|integer|gt:0',
            //'category' => 'required|exists:categories,id',
        ]);

        $offer->update([
            'discount' => $request->discount,
            'boughtProdNeeded' => $request->boughtProdNeeded,
        ]);

        return redirect()->route('Offers.index')->with('success', 'Offer updated successfully');
    }

    public function getUsersOffer($id, Request $request){
        $offer = Offer::find($id);
        $users = Offer::find($id)->users();
        $params = URLUtils::getParameters($request);
        $name = $params['name'];
        if($name){
            $users = Offer::getUsersWithName($offer,$name);
        }
        $users = $users->paginate(10);
        return view('Offers.showRealtedUsers', compact('users','offer'));

    }



}
