@extends('layouts.app')

@section('content')
<div class="container">
   <div class="row justify-content-center">
       <div class="col-md-8">

           <h1 class="mt-3">注文履歴詳細</h1>

           <hr>

           <div class="row">
               <div class="col-5">注文番号</div>
               <div class="col-7">{{ $cart_info->code }}</div>

               <div class="col-5">注文日時</div>
               <div class="col-7">{{ $cart_info->updated_at }}</div>

               <div class="col-5">合計金額</div>
               <div class="col-7">{{ $cart_info->price_total }}円</div>

               <div class="col-5">合計数量</div>
               <div class="col-7">{{ $cart_info->qty }}</div>
           </div>

           <hr>

           @foreach ($cart_contents as $product)
           <div class="row">
               <div class="col-md-12">
                   <!-- ⭐ idは使わない -->
                   <p>注文番号：{{ $product->number ?? 'なし' }}</p>
                   <p>数量：{{ $product->qty }}</p>
               </div>
           </div>
           <hr>
           @endforeach

       </div>
   </div>
</div>
@endsection