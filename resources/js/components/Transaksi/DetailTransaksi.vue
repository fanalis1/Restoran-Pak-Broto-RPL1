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

        <br />
        <br />
        <br />

        <template v-if="form.status == 'paid'">
            <!-- Untuk harga_bayar -->
            <div class="row">
                <div class="col-md-3">
                    <span style="font-weight: bold">Harga Bayar : </span>
                </div>
                <div class="col-md-9">
                    {{ form.harga_bayar }}
                </div>
            </div>

            <br />

            <!-- Untuk kembalian -->
            <div class="row">
                <div class="col-md-3">
                    <span style="font-weight: bold">Kembalian : </span>
                </div>
                <div class="col-md-9">
                    {{ form.harga_kembalian }}
                </div>
            </div>

            <br />
            <br />
        </template>

        <template v-if="form.status == 'waiting'">
            <b-button type="button" variant="danger" style="float: right; margin-left: 5px" @click="transaksiBatal()">Batal</b-button>
            <b-button type="button" variant="primary" style="float: right" @click="transaksiSedangBerjalan()">Sedang Berjalan</b-button>
        </template>
        <template v-else-if="form.status == 'void'">
            <b-button type="button" variant="warning" style="float: right" @click="transaksiKembali()">Kembalikan</b-button>
        </template>
        <template v-else-if="form.status == 'in progress'">
            <b-button :href="`/transaksi/${form.no_transaksi}/bayar`" type="button" variant="primary" style="float: right" v-if="user.jabatan == 'admin' || user.jabatan == 'kasir'">Bayar</b-button>
        </template>
        <template v-else-if="form.status == 'paid'">
            <b-button :href="`/transaksi/${form.no_transaksi}/print`" target="_blank" type="button" variant="primary" style="float: right" v-if="user.jabatan == 'admin' || user.jabatan == 'kasir'">Print</b-button>
        </template>
    </div>
</template>

<script>
export default {
    props: ['data', 'user'],
    data() {
        return {
            form: this.data
        }
    },
    methods: {
        transaksiBatal() {
            this.$swal({
                title: "Batalkan Transaksi",
                text: "Anda yakin akan membatalkan data transaksi ini?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya!",
                cancelButtonText: "Tidak!"
            }).then((result) => {
                if (result.isConfirmed) {
                    axios({
                        url: `/transaksi/${this.form.no_transaksi}/batal/change-status`,
                        method: 'post',
                    }).then((response) => {
                        this.form.status = response.data.status
                        this.$swal({
                            title: "Sukses",
                            text: "Data transaksi berhasil dibatalkan",
                            icon: "success"
                        })
                    })
                }
            })
        },
        transaksiKembali() {
            this.$swal({
                title: "Kembalikan Transaksi",
                text: "Anda yakin akan mengembalikan data transaksi ini?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya!",
                cancelButtonText: "Tidak!"
            }).then((result) => {
                if (result.isConfirmed) {
                    axios({
                        url: `/transaksi/${this.form.no_transaksi}/kembalikan/change-status`,
                        method: 'post',
                    }).then((response) => {
                        this.form.status = response.data.status
                        this.$swal({
                            title: "Sukses",
                            text: "Data transaksi berhasil dikembalikan",
                            icon: "success"
                        })
                    })
                }
            })
        },
        transaksiSedangBerjalan() {
            this.$swal({
                title: "Transaksi Sedang Berjalan",
                text: "Anda yakin akan transaksi pesanan ini sudah semua menu ada di pelanggan?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya!",
                cancelButtonText: "Tidak!"
            }).then((result) => {
                if (result.isConfirmed) {
                    axios({
                        url: `/transaksi/${this.form.no_transaksi}/sedang-berjalan/change-status`,
                        method: 'post',
                    }).then((response) => {
                        this.form.status = response.data.status
                        this.$swal({
                            title: "Sukses",
                            text: "Data transaksi berhasil diubah untuk pelanggan",
                            icon: "success"
                        })
                    })
                }
            })
        },
    }
}
</script>