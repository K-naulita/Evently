<?php
namespace App\Http\Controllers;
use App\Models\{Event,EventCategory};
class HomeController extends Controller{ function index(){
 $q=Event::public()->with('category');
 return view('home',['categories'=>EventCategory::all(),'latest'=>(clone $q)->latest()->take(6)->get()->each(fn($e)=>$e->min_price=$e->ticketTypes()->min('price')),
  'thisWeek'=>(clone $q)->whereBetween('start_date',[now()->startOfWeek(),now()->endOfWeek()])->orderBy('start_date')->take(7)->get()]);}}
