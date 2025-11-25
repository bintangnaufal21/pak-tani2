<x-layoutSeller title="Detail Pesanan">
  @php
    $order = ['id'=>101,'customer'=>'Ibu Sari','address'=>'Jl. Kebon Jeruk 10','items'=>[['name'=>'Timun','qty'=>2,'price'=>15000]],'total'=>45000,'status'=>'pending','date'=>'2025-11-18 09:21'];
  @endphp

  <div style="display:flex;justify-content:space-between;align-items:center">
    <h1>Detail Pesanan #{{ $order['id'] }}</h1>
    <a href="{{ route('seller.orders.index') }}" class="btn outline">Kembali</a>
  </div>

  <div style="margin-top:12px;background:#fff;padding:14px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.03);max-width:800px">
    <p><strong>Pemesan:</strong> {{ $order['customer'] }}</p>
    <p><strong>Alamat:</strong> {{ $order['address'] }}</p>
    <p><strong>Waktu:</strong> {{ $order['date'] }}</p>

    <table style="width:100%;margin-top:12px;border-collapse:collapse">
      <thead>
        <tr style="text-align:left">
          <th>Produk</th><th>qty</th><th>Harga</th><th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order['items'] as $it)
          <tr>
            <td>{{ $it['name'] }}</td>
            <td>{{ $it['qty'] }}</td>
            <td>Rp {{ number_format($it['price'],0,',','.') }}</td>
            <td>Rp {{ number_format($it['qty'] * $it['price'],0,',','.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div style="text-align:right;margin-top:12px">
      <strong>Total: Rp {{ number_format($order['total'],0,',','.') }}</strong>
      <div style="margin-top:8px">
        <button class="btn">Konfirmasi Pengiriman</button>
        <button class="btn outline">Hubungi Pembeli</button>
      </div>
    </div>
  </div>
</x-layoutSeller>
