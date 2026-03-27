@extends('layouts.app')

@section('content')
<div class="container">
   <div class="row justify-content-center">
       <div class="col-md-8">
           <span>
               <a href="{{ route('mypage') }}">マイページ</a> > 注文履歴
           </span>

           <div class="container mt-4">
               <table class="table">
                   <thead>
                       <tr>
                           <th>注文番号</th>
                           <th>購入日時</th>
                           <th>合計金額</th>
                           <th>詳細</th>
                       </tr>
                   </thead>
                   <tbody>
                       @foreach($billings as $billing)
                       <tr>
                           <td>{{ $billing->code }}</td>
                           <td>{{ $billing->created_at }}</td>
                           <td>{{ $billing->price_total }}</td>
                           <td>
                               <!-- ⭐ codeを渡す -->
                               <a href="{{ route('mypage.cart_history_show', $billing->code) }}">
                                   詳細を確認する
                               </a>
                           </td>
                       </tr>
                       @endforeach
                   </tbody>
               </table>
           </div>
       </div>
   </div>
</div>
@endsection