<div>
    <table style="margin-bottom: 20px">
        <tr>
            <td>
                <img src="data:image/jpg;base64,{{ base64_encode(file_get_contents(public_path('logo.jpg'))) }}" style="width: 50px;padding-right: 10px">
            </td>
            <td>
                <h1 style="font-size: 1.5rem;margin: 0px;line-height: 1.5rem;">RS. Delta Surya</h1>
                <p style="font-size: 1rem;margin: 0px">Jl. Pahlawan No.9, Jati, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61211</p>
            </td>
        </tr>
    </table>

    <h2 style="font-size: 1.2rem;margin: 0px;line-height: 1.5rem;margin-bottom: 20px;text-align: center;">Resi Pembayaran Obat</h2>
    <table sytle="width: 100%">
        <tr>
            <td style="width: 200px">Nama Pasien</td>
            <td style="text-align: right">{{ $checkup->patient->name }}</td>
        </tr>
        <tr>
            <td>Tanggal Pemeriksaan</td>
            <td style="text-align: right">{{ $checkup->date }}</td>
        </tr>
        <tr>
            <td colspan="2" style="padding-top: 20px;">
                <table style="width: 100%;border-top: 2px solid #ccc">
                    <thead>
                        <tr>
                            <th style="text-align: left;padding-bottom: 5px;pading-top:5px;">Nama Obat</th>
                            <th style="text-align: right;padding-left: 40px;padding-bottom: 5px;pading-top:5px;">Qty</th>
                            <th style="text-align: right;padding-left: 40px;padding-bottom: 5px;pading-top:5px;">Harga</th>
                            <th style="text-align: right;padding-left: 40px;padding-bottom: 5px;pading-top:5px;">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($checkup->recipe->details as $detail)
                            <tr>
                                <td style="vertical-align:top;padding-right: 30px">
                                    {{ $detail->medicine_name }} <br>
                                </td>
                                <td style="vertical-align:top;text-align: right">
                                    {{ $detail->qty }}
                                </td>
                                <td style="vertical-align:top;text-align: right">
                                    Rp {{ number_format($detail->medicine_price, 0) }}
                                </td>
                                <td style="vertical-align:top;text-align: right">
                                    Rp {{ number_format($detail->medicine_price * $detail->qty, 0) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" style="text-align: left;padding-top: 20px;">
                                TOTAL
                            </th>
                            <th style="text-align: right">
                                Rp {{ number_format($checkup->recipe->totalPrice(), 0) }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </td>
        </tr>
    </table>
</div>