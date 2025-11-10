@extends('adminlte::page')

@section('title', 'Transactions')

@section('content_header')
<h1>Transactions</h1>
@stop

@section('plugins.Datatables', true)

@php
    $heads = [
        ['label' => 'No.', 'no-export' => true, 'width' => 5],
        'Transaction Code',
        'Transaction Date',
        'Transaction Time',
        'Total Payment',
        'Nominal Payment',
        'Change',
        'Payment Method',
        ['label' => 'Actions', 'no-export' => true, 'width' => 5],
    ];
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Transactions</h3>
        <div class="card-tools">
            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">Add Transaction</a>
        </div>
    </div>
    <div class="card-body">
        <x-adminlte-datatable id="table1" :heads="$heads" striped hoverable with-buttons compressed>
            @foreach ($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaction->transaction_code }}</td>
                    <td>{{ $transaction->created_at->format('Y-m-d') }}</td>
                    <td>{{ $transaction->created_at->format('H:i:s') }}</td>
                    <td>Rp. {{ number_format($transaction->total_payment, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($transaction->nominal_payment, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($transaction->change, 0, ',', '.') }}</td>
                    <td>{{ $transaction->payment_method }}</td>
                    <td class="text-center">
                    </td>
                </tr>
            @endforeach
        </x-adminlte-datatable>
    </div>

</div>
@stop

@section('css')

@stop

@section('js')
@stop