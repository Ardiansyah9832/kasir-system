<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="/petugas" 
        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl ">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ">
            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
    </a>
        
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="p-8">

        <h1 class="text-3xl font-bold mb-6">Produk</h1>

        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-50 text-gray-500 text-sm">
                    <tr>
                        <th class="p-4">Gambar</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Stok</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($products as $p)
                    <tr class="border-t">

                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/'.$p->image) }}"
                                    class="w-14 h-14 rounded object-cover">
                            </div>
                        </td>
                        <td class="p-4">{{ $p->name }}</td>

                        <td class="p-4">
                            Rp {{ number_format($p->price) }}
                        </td>

                        <td class="p-4">
                            <span class="{{ $p->stock == 0 ? 'text-red-500' : 'text-green-600' }}">
                                {{ $p->stock }}
                            </span>
                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>
</body>
</html>