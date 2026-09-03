<x-app-layout>
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4 mb-8">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#0AB600] text-white">
                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                </span>
                <div>
                    <h1 class="text-2xl font-bold text-[#111827] leading-tight">
                        {{ __('Keranjang Belanja') }}
                    </h1>
                    <p class="text-sm text-[#4B5563]">
                        Kelola item pembelian Anda
                    </p>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-[#E8F8E8] border border-[#BBEABE] text-[#088E00] px-4 py-3 rounded-xl font-medium text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($cartItems->isEmpty())
                <div class="bg-white border border-[#E5E7EB] rounded-2xl p-12 text-center">
                    <span class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-[#F8F9FA] border border-[#E5E7EB] text-[#9CA3AF] mb-4">
                        <i class="fa-solid fa-basket-shopping text-2xl"></i>
                    </span>
                    <h2 class="text-base font-semibold text-[#111827] mb-1">Keranjang belanja Anda kosong</h2>
                    <p class="text-sm text-[#6B7280] mb-6">Belum ada produk yang ditambahkan ke keranjang.</p>
                    <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 bg-[#0AB600] hover:bg-[#089A00] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition">
                        Lanjutkan Belanja
                    </a>
                </div>
            @else
                <div class="bg-white border border-[#E5E7EB] rounded-2xl overflow-hidden p-6">
                    <div class="divide-y divide-[#E5E7EB]">
                        @foreach($cartItems as $item)
                            <div class="py-4 flex flex-col md:flex-row items-start md:items-center gap-4">
                                <!-- Product Image -->
                                <div class="flex-shrink-0">
                                    @if($item->product->photo)
                                        <img src="{{ asset('storage/'.$item->product->photo) }}" 
                                             alt="{{ $item->product->nama }}" 
                                             class="w-20 h-20 object-cover rounded-xl border border-[#E5E7EB]">
                                    @else
                                        <div class="w-20 h-20 bg-[#F8F9FA] border border-[#E5E7EB] rounded-xl flex items-center justify-center">
                                            <span class="text-[#9CA3AF] text-xs font-semibold">No Image</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Product Info -->
                                <div class="flex-grow">
                                    <h3 class="font-bold text-[#111827]">{{ $item->product->nama }}</h3>
                                    <p class="text-[#6B7280] text-sm">{{ $item->product->category }}</p>
                                    <p class="text-[#0AB600] font-bold mt-1">
                                        Rp {{ number_format($item->product->harga) }}
                                    </p>
                                </div>
                                
                                <!-- Quantity Controls -->
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" 
                                               name="quantity" 
                                               value="{{ $item->quantity }}" 
                                               min="1" 
                                               max="{{ $item->product->jumlah }}"
                                               class="w-16 text-center border border-[#E5E7EB] rounded-lg py-1.5 text-sm font-semibold text-[#111827] outline-none focus:border-[#0AB600]">
                                        <button type="submit" class="p-2 text-[#0AB600] hover:bg-[#E8F8E8] rounded-lg transition" title="Update">
                                            <i class="fa-solid fa-arrows-rotate"></i>
                                        </button>
                                    </form>
                                    
                                    <!-- Remove Button -->
                                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-[#EF4444] hover:bg-[#FEE2E2] rounded-lg transition" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                
                                <!-- Subtotal -->
                                <div class="font-bold text-[#111827] text-right min-w-[120px]">
                                    Rp {{ number_format($item->quantity * $item->product->harga) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Cart Summary -->
                    <div class="mt-6 border-t border-[#E5E7EB] pt-6">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-lg text-[#111827]">Total:</span>
                            <span class="font-extrabold text-xl text-[#0AB600]">Rp {{ number_format($total) }}</span>
                        </div>
                        
                        <div class="mt-6 flex justify-between gap-4">
                            <a href="{{ route('user.dashboard') }}" 
                               class="px-5 py-2.5 bg-white border border-[#E5E7EB] hover:bg-gray-50 text-[#4B5563] font-semibold text-sm rounded-lg transition">
                                Lanjutkan Belanja
                            </a>
                            <button class="px-6 py-2.5 bg-[#0AB600] hover:bg-[#089A00] text-white font-semibold text-sm rounded-lg transition">
                                Proses Checkout
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>