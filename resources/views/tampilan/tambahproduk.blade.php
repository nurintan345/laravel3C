<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-900">Tambah Produk Baru</h1>
            <p class="mt-2 text-gray-600">Silakan isi formulir di bawah untuk menambahkan produk baru</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Nama Produk -->
                <div class="form-group">
                    <label for="txtnama" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Produk
                        <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="txtnama"
                        name="txtnama"
                        placeholder="Masukkan nama produk"
                        class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200"
                        required
                    >
                </div>

                <!-- Deskripsi -->
                <div class="form-group">
                    <label for="txtdeskripsi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi
                        <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="txtdeskripsi"
                        name="txtdeskripsi"
                        placeholder="Masukkan deskripsi produk"
                        rows="4"
                        class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 resize-none"
                        required
                    ></textarea>
                </div>

                <!-- Harga -->
                <div class="form-group">
                    <label for="txtharga" class="block text-sm font-semibold text-gray-700 mb-2">
                        Harga
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-gray-600 font-semibold">Rp</span>
                        <input 
                            type="number" 
                            id="txtharga"
                            name="txtharga"
                            placeholder="0"
                            class="w-full pl-12 pr-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200"
                            required
                        >
                    </div>
                </div>

                <!-- Stok -->
                <div class="form-group">
                    <label for="txtstok" class="block text-sm font-semibold text-gray-700 mb-2">
                        Stok
                        <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="txtstok"
                        name="txtstok"
                        placeholder="0"
                        class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200"
                        required
                    >
                </div>

                <!-- Buttons -->
                <div class="flex gap-4 pt-8">
                    <button 
                        type="submit"
                        class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105 active:scale-95"
                    >
                        💾 Simpan Produk
                    </button>
                    <button 
                        type="reset"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-200"
                    >
                        🔄 Batal
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-4">
            <p class="text-sm text-blue-800">
                <span class="font-semibold">ℹ️ Informasi:</span> Semua field dengan tanda <span class="text-red-500">*</span> wajib diisi sebelum menyimpan.
            </p>
        </div>
    </div>
</body>
</html>