<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

use Illuminate\View\View;

use Illuminate\Http\RedirectResponse;

//untuk error tambahin use Illuminate\View\View; 

class ProductController extends Controller //function harus ada di dalam class
{
    public function index() : View //: View (klo error->ga kebaca datanya)
    {
        //coding untuk mengambil data dari model dengan munculin data cuma 10 per halamannya. codingan ada di kurung kurawalnya
        
        $products = Product::latest()->paginate(10); //paginate buat munculin seberapa bnyk data yg muncul dalam satu halaman

        //ini akses ke view bersama dengan data: muncul data di view
        return view('tampilan.index', compact('products')); //kalo bikin folder lagi di view sebutin dulu foldenya baru nama filenya. trs di compact itu apapun yang mau dikirim bersama ke view. nah products ini diambil dari line 14 yg ada $nya tp $ gausah dibawa
    }

    public function create() : View 
    {
        return view('tampilan.tambahproduk'); 
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate=([ //menjalankan validasi
            'txtnama' => 'required',
            'txtdeskripsi' => 'required|min:5', //pembatas pake |
            'txtharga' => 'required|numeric',
            'txtstok' => 'required|numeric'
        ]);

        //ngoding untuk membuat validasi
        Product::create([ //manggil data ke model lalu suruh model produk menjalankan query simpan
            'tittle' => $request->txtnama, //biar ga diterima mentah" pake $request dulu sesuai dengan yang sudah dibuat pada validari sebelumnya
            'deskripsi' => $request->txtdeskripsi, //nama sblm panah sesuaikan dengan nama tabel yang ada di phpmyadmin
            'harga' => $request->txtharga,
            'stock' => $request->txtstok
        ]);

        return redirect()->route('products.index'); //pokoknya nama yang di dalam kurung harus sesuai dengan nama yg ada pas cek php artisan route:list di terminal 

    }

    public function edit(string $id) : View //isi dari function ini diarahin ke model 
    {
        //untuk ambil data berdasarkan id(primary key)
        $products = Product::findOrFail($id); 

        //ini coding untuk mengoper data dari controler ke view bersama data yang sudah didapat berdasarkan id
        return view('tampilan.editproduk', compact('products'));
    }

    public function update(Request $request, $id) : RedirectResponse //
    {
        $request->validate=([ //menjalankan validasi
            'txtnama' => 'required',
            'txtdeskripsi' => 'required|min:5', //pembatas pake |
            'txtharga' => 'required|numeric',
            'txtstok' => 'required|numeric'
        ]);

        //cari data dulu yang mau diubah berdasarkan (id)
        $products = Product::findOrFail($id); 

        //ngoding untuk membuat validasi
        $products->update([ //manggil data ke model lalu suruh model produk menjalankan query simpan
            'tittle' => $request->txtnama, //biar ga diterima mentah" pake $request dulu sesuai dengan yang sudah dibuat pada validari sebelumnya
            'deskripsi' => $request->txtdeskripsi, //nama sblm panah sesuaikan dengan nama tabel yang ada di phpmyadmin
            'harga' => $request->txtharga,
            'stock' => $request->txtstok,
        ]);

        return redirect()->route('products.index');
    }

    public function destroy(string $id) : RedirectResponse
    {
        $products = Product::findOrFail($id);

        $products->delete();

        return redirect()->route('products.index');
    }
    
}
