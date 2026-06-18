@extends('layouts.app')
@section('title', 'Profit Report')
@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Profit & Loss Report</h1>
        <form method="GET" action="{{ route('reports.profit') }}" class="bg-white p-4 rounded-xl shadow-sm mb-6 flex gap-4">
            <div><label>From</label><input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="border rounded-lg px-3 py-2"></div>
            <div><label>To</label><input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="border rounded-lg px-3 py-2"></div>
            <button type="submit" class="bg-matrix-green text-white px-4 py-2 mt-6 rounded-lg">Filter</button>
        </form>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm"><h3 class="text-lg font-semibold text-gray-600">Total Revenue (Sales)</h3><p class="text-3xl font-bold text-matrix-green">UGX {{ number_format($revenue) }}</p></div>
            <div class="bg-white p-6 rounded-xl shadow-sm"><h3 class="text-lg font-semibold text-gray-600">Total Cost of Goods Sold</h3><p class="text-3xl font-bold text-red-500">UGX {{ number_format($cost) }}</p><p class="text-xs text-gray-400">*Approximate (based on purchase cost)</p></div>
            <div class="bg-white p-6 rounded-xl shadow-sm"><h3 class="text-lg font-semibold text-gray-600">Net Profit</h3><p class="text-3xl font-bold {{ $profit >= 0 ? 'text-green-600' : 'text-red-600' }}">UGX {{ number_format($profit) }}</p></div>
        </div>
    </div>
@endsection
