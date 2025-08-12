@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-[#F8F4F0] font-sans">

    <!-- Sidebar -->
    <div class="w-1/6 bg-gradient-to-b from-[#5C4033] to-[#8B5E3C] p-4 flex flex-col space-y-4 text-white shadow-lg">
        <h2 class="text-2xl font-bold mb-6">☕ Kasir Cafe</h2>
        <a href="#" class="bg-[#D7BFAE] text-[#5C4033] rounded px-3 py-2 text-center font-semibold hover:bg-[#E6D3C5] transition">History</a>
        <a href="#" class="bg-[#D7BFAE] text-[#5C4033] rounded px-3 py-2 text-center font-semibold hover:bg-[#E6D3C5] transition">Settings</a>
        <a href="#" class="bg-red-500 rounded px-3 py-2 text-center font-semibold hover:bg-red-600 transition">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Kategori Menu -->
        <div class="bg-gradient-to-r from-[#8B5E3C] to-[#A47148] px-6 py-3 flex space-x-4 text-white shadow">
            <button class="bg-[#D7BFAE] text-[#5C4033] rounded px-4 py-2 font-semibold hover:bg-[#E6D3C5] transition">Coffee</button>
            <button class="bg-[#D7BFAE] text-[#5C4033] rounded px-4 py-2 font-semibold hover:bg-[#E6D3C5] transition">Drink</button>
            <button class="bg-[#D7BFAE] text-[#5C4033] rounded px-4 py-2 font-semibold hover:bg-[#E6D3C5] transition">Snack</button>
            <button class="bg-[#D7BFAE] text-[#5C4033] rounded px-4 py-2 font-semibold hover:bg-[#E6D3C5] transition">Food</button>
        </div>

        <div class="flex flex-1 overflow-hidden">

            <!-- Menu List -->
            <div class="flex-1 bg-[#F8F4F0] p-4 overflow-y-auto">
                <div class="grid grid-cols-4 gap-4">
                    @foreach ($drinkMenus as $drink)
                        <div class="bg-white rounded-lg shadow p-3 flex flex-col items-center hover:shadow-lg transition border border-[#E6D3C5]">
                            <img src="{{ asset($drink->image) }}" alt="{{ $drink->name }}" class="w-24 h-24 object-cover mb-2 rounded">
                            <span class="font-semibold text-[#5C4033]">{{ $drink->name }}</span>
                            <span class="text-gray-600">Rp {{ number_format($drink->price, 0, ',', '.') }}</span>
                            <button class="bg-[#8B5E3C] text-white px-3 py-1 rounded mt-2 hover:bg-[#6F4E37] transition">Add</button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="w-1/4 bg-white p-4 border-l border-[#E6D3C5] flex flex-col shadow-inner">
                <h2 class="text-lg font-bold mb-4 text-[#5C4033]">Bill Details</h2>
                <div class="flex space-x-2 mb-4">
                    <button class="bg-[#8B5E3C] text-white px-3 py-1 rounded hover:bg-[#6F4E37] transition">Dine-In</button>
                    <button class="bg-[#E6D3C5] text-[#5C4033] px-3 py-1 rounded hover:bg-[#D7BFAE] transition">Takeaway</button>
                </div>

                <div class="flex-1 overflow-y-auto">
                    @forelse ($orderItems as $item)
                        <div class="flex justify-between items-center border-b border-[#E6D3C5] py-2">
                            <div>
                                <p class="font-semibold text-[#5C4033]">{{ $item->name }}</p>
                                <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <span class="text-[#5C4033]">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">Belum ada pesanan</p>
                    @endforelse
                </div>

                <!-- Summary -->
                <div class="mt-4 border-t border-[#E6D3C5] pt-2 space-y-1 text-[#5C4033]">
                    <p>Sub Total: Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                    <p>Discount: Rp {{ number_format($discount, 0, ',', '.') }}</p>
                    <p>Tax: Rp {{ number_format($tax, 0, ',', '.') }}</p>
                    <p class="font-bold text-lg">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
                </div>

                <button class="bg-[#8B5E3C] text-white w-full py-2 rounded mt-4 font-semibold hover:bg-[#6F4E37] transition">Pay</button>
            </div>
        </div>
    </div>
</div>
@endsection
