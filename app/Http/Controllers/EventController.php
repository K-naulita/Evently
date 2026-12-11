<?php
namespace App\Http\Controllers;
use App\Models\{Event,EventCategory};use Illuminate\Http\Request;
class EventController extends Controller{
 function index(Request $r){
  $q=Event::public()->with('category')->withMin('ticketTypes as min_price','price');
  $q->when($r->q,fn($x,$v)=>$x->where('title','like',"%$v%"))->when($r->category,fn($x,$v)=>$x->where('category_id',$v))
    ->when($r->city,fn($x,$v)=>$x->where('city','like',"%$v%"))->when($r->date,fn($x,$v)=>$x->whereDate('start_date',$v));
  return view('events.index',['events'=>$q->orderBy('start_date')->paginate(9),'categories'=>EventCategory::all()]);}
 function show($slug){$e=Event::public()->with(['category','organizer','ticketTypes'])->where('slug',$slug)->firstOrFail();return view('events.show',['event'=>$e]);}}
