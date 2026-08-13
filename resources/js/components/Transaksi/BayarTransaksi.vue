<template>
    <div>
        <!-- Untuk nama pelanggan -->
        <div class="row">
            <div class="col-md-3">
                <span style="font-weight: bold">Nama Pelanggan : </span>
            </div>
            <div class="col-md-9">
                {{ form.nama_pelanggan }}
            </div>
        </div>

        <br />
        <br />

        <!-- Untuk nomor meja -->
        <div class="row">
            <div class="col-md-3">
                <span style="font-weight: bold">No. Meja : </span>
            </div>
            <div class="col-md-9">
                {{ form.no_meja }}
            </div>
        </div>

        <br />
        <br />

        <!-- Untuk list menu -->
        <span style="font-weight: bold">Menu : </span>
        
        <br />

        <div class="row">
            <div class="col-md-12">
                <table id="table-form-menu" role="table" aria-busy="false" aria-colcount="5" class="table b-table table-striped table-hover">
                    <thead role="rowgroup">
                        <tr>
                            <th role="columnheader" scope="col" aria-colindex="1">No</th>
                            <th role="columnheader" scope="col" aria-colindex="2">Nama</th>
                            <th role="columnheader" scope="col" aria-colindex="3">Jumlah Pesanan</th>
                            <th role="columnheader" scope="col" aria-colindex="4">Harga Satuan</th>
                            <th role="columnheader" scope="col" aria-colindex="5">Harga Pesanan</th>
                        </tr>
                    </thead>
                    <tbody role="rowgroup">
                        <tr v-for="(menu, index) in form.menu" :key="index">
                            <td>{{ index + 1 }}</td>
                            <td>{{ menu.nama }}</td>
                            <td>{{ menu.pivot.jumlah_pesanan }}</td>
                            <td>{{ menu.harga }}</td>
                            <td>{{ menu.pivot.harga_pesanan }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <br />
        <br />
        <br />

        <div class="row">
            <div class="col" style="text-align: right; font-size: 20px; font-weight: bold;">
                <span>Total Harga : Rp. {{ form.total_harga }}</span>
            </div>
        </div>

        <b-form @submit="onSubmit">
            <b-form-group
                id="input-group-harga-bayar"
                label="Harga Bayar"
                label-for="input-harga-bayar"
            >
                <b-form-input
                    id="input-harga-bayar"
                    v-model="form.harga_bayar"
                    type="text"
                    placeholder="Masukkan Harga Bayar"
                    @input="hitungHarga()"
                    required
                ></b-form-input>
            </b-form-group>

            <b-form-group
                id="input-group-kembalian"
                label="Kembalian"
                label-for="input-kembalian"
            >
                <b-form-input
                    id="input-kembalian"
                    v-model="form.harga_kembalian"
                    type="text"
                    readonly
                ></b-form-input>
            </b-form-group>

            <br />
            <br />
            <br />

            <b-button type="submit" variant="primary" style="float: right">Simpan</b-button>
        </b-form>
    </div>
</template>

<script>
export default {
    props: ['data'],
    data() {
        return {
            form: this.data
        }
    },
    methods: {
        // Untuk menghitung harga
        hitungHarga() {
            this.form.harga_kembalian = this.form.harga_bayar - this.form.total_harga
        },

        // Untuk menyimpan data
        onSubmit(event) {
            event.preventDefault()
            axios({
                url: `/transaksi/${this.form.no_transaksi}/bayar`,
                method: "post",
                data: this.form
            }).then((res) => {
                if (res.status == 200) {
                    window.location.href='/transaksi'
                }
            })
        },
    }
}
</script>