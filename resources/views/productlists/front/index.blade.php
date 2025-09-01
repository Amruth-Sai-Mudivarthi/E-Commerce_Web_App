@extends('layouts.app')
@section('content')
<div class="listing-section">
    <div class="product">
      @foreach($products as $row)
      <div class="image-box">
        <div class="images" style="background-image: url('{{ asset('image/'.$row->image) }}');">
        </div>
      </div>
      <div class="text-box">
        <h2 class="item">{{$row->name}}</h2>
        <h3 class="price">{{$row->price}}</h3>
        <p class="description">{{$row->description}}</p>
        <label for="item-1-quantity">Quantity:</label>
        <input type="text" name="item-1-quantity" id="item-1-quantity" value="{{$row->quantity}}">
        <button type="button" name="item-1-button" id="item-1-button">Add to Cart</button>
      </div>
      @endforeach
    
  </div>

  @endsection