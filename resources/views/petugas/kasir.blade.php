<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir</title>
</head>
<body>
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="flex gap-6 p-6">
        <div class="w-2/3 grid grid-cols-3 gap-4">
        @foreach($products as $p)
    <div class="bg-white p-4 rounded-xl shadow text-center">

        <img src="{{ asset('storage/'.$p->image) }}"
            class="w-full h-32 object-cover rounded">

        <h3 class="font-bold mt-2">{{ $p->name }}</h3>
        <p class="text-gray-500">Rp {{ number_format($p->price) }}</p>

        <form action="/cart/add/{{ $p->id }}" method="POST">
            @csrf
            <button class="bg-blue-500 text-white px-3 py-1 mt-2 rounded">
                + Tambah
            </button>
        </form>

    </div>
    @endforeach

    </div>

    <!-- CART -->
    <div class="w-1/3 bg-white p-4 rounded-xl shadow">

    <h2 class="font-bold mb-4">Keranjang</h2>

    @forelse($cart as $id => $item)
    <div class="flex justify-between items-center mb-3">

        <div>
            <p class="font-semibold">{{ $item['name'] }}</p>
            <p class="text-sm text-gray-500">
                Rp {{ number_format($item['price']) }}
            </p>
        </div>

        <div class="flex items-center gap-2">

            <!-- MINUS -->
            <form action="/cart/update/{{ $id }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="minus">
                <button class="bg-gray-300 px-2 rounded">-</button>
            </form>

            <span>{{ $item['qty'] }}</span>

            <!-- PLUS -->
            <form action="/cart/update/{{ $id }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="plus">
                <button class="bg-blue-500 text-white px-2 rounded">+</button>
            </form>

        </div>

    </div>

    <!-- TOTAL PER ITEM -->
    <p class="text-right text-sm text-gray-500 mb-3">
        Total: Rp {{ number_format($item['price'] * $item['qty']) }}
    </p>

    @endforeach

    </div>

</div>
</body>
</html>