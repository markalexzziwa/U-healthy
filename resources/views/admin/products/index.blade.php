@extends('layouts.app')

@section('title', 'Products Inventory - THE MATRIX')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Header with stats -->
        <div class="mb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Products Inventory</h1>
                    <p class="text-gray-600 mt-1">Manage all your pharmaceutical products</p>
                </div>
                <div class="flex gap-3">
                    @if(auth()->user()->role !== 'cashier')
                        <a href="{{ route('categories.index') }}" class="bg-gray-600 text-white px-5 py-2 rounded-lg shadow-md hover:bg-gray-700 transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"></path></svg>
                            Manage Categories
                        </a>
                        <a href="{{ route('products.create') }}" class="bg-gradient-to-r from-matrix-green to-matrix-blue text-white px-5 py-2 rounded-lg shadow-md hover:shadow-lg transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Add New Product
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Search & Filters Card -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" placeholder="Name, generic name or batch..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green focus:border-matrix-green"
                           value="{{ request('search') }}">
                </div>
                <div class="w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort by</label>
                    <select name="sort" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green">
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                        <option value="stock_asc" {{ request('sort') == 'stock_asc' ? 'selected' : '' }}>Stock (Low to High)</option>
                        <option value="expiry_asc" {{ request('sort') == 'expiry_asc' ? 'selected' : '' }}>Expiry (Soonest)</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="bg-matrix-green text-white px-5 py-2 rounded-lg hover:bg-matrix-green-dark transition">Filter</button>
                    @if(request()->anyFilled(['search', 'category', 'sort']))
                        <a href="{{ route('products.index') }}" class="ml-2 text-gray-600 hover:text-gray-800 px-3 py-2">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batch #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price (UGX)</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                <div class="text-sm text-gray-500">{{ $product->generic_name }}</div>
                            </td>
                            <td class="px-6 py-4">
                        <span class="inline-flex px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            {{ $product->category->name }}
                        </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $product->batch_number }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $expiry = \Carbon\Carbon::parse($product->expiry_date);
                                    $isExpired = $expiry->isPast();
                                    // Calculate full months difference (not absolute, negative if expired)
                                    $monthsLeft = $isExpired ? -1 : now()->diffInMonths($expiry);
                                    $isExpiringSoon = !$isExpired && $monthsLeft <= 5;
                                @endphp
                                @if($isExpired)
                                    <span class="text-red-600 text-sm font-medium">{{ $expiry->format('Y-m-d') }}</span>
                                    <span class="ml-1 text-xs text-red-500">(Expired)</span>
                                @elseif($isExpiringSoon)
                                    <span class="text-orange-600 text-sm font-medium">{{ $expiry->format('Y-m-d') }}</span>
                                    <span class="ml-1 text-xs text-orange-500">(Soon)</span>
                                @else
                                    <span class="text-gray-600 text-sm">{{ $expiry->format('Y-m-d') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $stockClass = $product->quantity <= 10 ? 'bg-red-100 text-red-800' : ($product->quantity <= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800');
                                @endphp
                                <span class="inline-flex px-2 py-1 text-xs rounded-full {{ $stockClass }} font-medium">
                            {{ $product->quantity }} units
                        </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ number_format($product->price) }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-800" title="View">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                @if(auth()->user()->role !== 'cashier')
                                    <a href="{{ route('products.edit', $product) }}" class="text-green-600 hover:text-green-800" title="Edit">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                @endif
                                @if(auth()->user()->role === 'admin')
                                    <button type="button" onclick="confirmDelete({{ $product->id }})" class="text-red-600 hover:text-red-800" title="Delete">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                    <form id="delete-form-{{ $product->id }}" action="{{ route('products.destroy', $product) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                No products found.
                                @if(auth()->user()->role !== 'cashier')
                                    <a href="{{ route('products.create') }}" class="text-matrix-green hover:underline">Add your first product</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function confirmDelete(productId) {
                if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                    document.getElementById('delete-form-' + productId).submit();
                }
            }
        </script>
    @endpush
@endsection
