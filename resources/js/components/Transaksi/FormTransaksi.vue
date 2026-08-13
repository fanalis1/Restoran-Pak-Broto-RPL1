<template>
    <div>
        <b-form @submit="onSubmit">
            <b-form-group
                id="input-group-nama-pelanggan"
                label="Nama Pelanggan"
                label-for="input-nama-pelanggan"
            >
                <b-form-input
                    id="input-nama-pelanggan"
                    v-model="form.nama_pelanggan"
                    type="text"
                    placeholder="Masukkan Nama Pelanggan"
                    required
                ></b-form-input>
            </b-form-group>

            <b-form-group
                id="input-group-no-meja"
                label="No Meja"
                label-for="input-no-meja"
            >
                <b-form-input
                    id="input-no-meja"
                    v-model="form.no_meja"
                    type="number"
                    placeholder="Masukkan No Meja"
                    required
                ></b-form-input>
            </b-form-group>

            <b>Menu</b>
            <br />
            <br />
            <table id="table-form-menu" role="table" aria-busy="false" aria-colcount="5" class="table b-table table-striped table-hover">
                <thead role="rowgroup">
                    <tr>
                        <th role="columnheader" scope="col" aria-colindex="1">No</th>
                        <th role="columnheader" scope="col" aria-colindex="2">Nama</th>
                        <th role="columnheader" scope="col" aria-colindex="3">Jumlah Pesanan</th>
                        <th role="columnheader" scope="col" aria-colindex="4">Harga Satuan</th>
                        <th role="columnheader" scope="col" aria-colindex="5">Harga Pesanan</th>
                        <th role="columnheader" scope="col" aria-colindex="6">Aksi</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    <tr role="row" v-for="(menu, index) in form.menu" :key="index">
                        <td aria-colindex="1" role="cell">{{ index + 1 }}</td>
                        <td aria-colindex="2" role="cell">
                            <multiselect 
                                v-model="menu.nama" 
                                :options="listMenu" 
                                track-by="id"
                                label="nama"
                                :allow-empty="false"
                                :multiple="false"
                                :searchable="true"
                                placeholder="Ketik untuk mencari..."
                                @input.native="cariMenu($event)"
                                @select="pilihMenu($event, index)"
                            ></multiselect>
                        </td>
                        <td aria-colindex="3" role="cell">
                            <b-form-input
                                :id="'input-jumlah-pesanan-' + index"
                                v-model="menu.jumlah_pesanan"
                                type="number"
                                @input="inputJumlahPesanan($event, index)"
                                placeholder="Masukkan Jumlah Pesanan"
                                required
                            ></b-form-input>
                        </td>
                        <td aria-colindex="4" role="cell">
                            <b-form-input
                                :id="'input-harga-satuan-' + index"
                                v-model="menu.harga_satuan"
                                type="text"
                                readonly
                            ></b-form-input>
                        </td>
                        <td aria-colindex="4" role="cell">
                            <b-form-input
                                :id="'input-harga-pesanan-' + index"
                                v-model="menu.harga_pesanan"
                                type="text"
                                readonly
                            ></b-form-input>
                        </td>
                        <td aria-colindex="5" role="cell">
                            <b-button type="button" variant="danger" v-if="form.menu.length > 1" @click="hapusMenu(index)">Hapus</b-button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <b-button type="button" style="background-color: black; color: white" @click="tambahMenu()">Tambah Menu</b-button>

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

            <b-button type="submit" variant="primary" style="float: right">Simpan</b-button>
        </b-form>
    </div>
</template>

<script>
export default {
    data() {
        return {
            form: {
                nama_pelanggan: '',
                no_meja: '',
                total_harga: 0,
                menu: [
                    {
                        id: '',
                        nama: '',
                        jumlah_pesanan: 0,
                        harga_satuan: 0,
                        harga_pesanan: 0,
                    }
                ],
            },
            listMenu: [],
        }
    },
    methods: {
        // Untuk menambah menu
        tambahMenu() {
            this.form.menu.push({
                id: '',
                nama: '',
                jumlah_pesanan: 0,
                harga_satuan: 0,
                harga_pesanan: 0,
            })
        },

        // Untuk menghapus menu
        hapusMenu(index) {
            this.form.menu.splice(index, 1)
        },

        // Untuk mencari menu
        cariMenu(event) {
            axios({
                url: '/menu/get-data-menu',
                method: 'get',
                params: {
                    search: event.target.value
                }
            }).then((response) => {
                this.listMenu = response.data
            })
        },

        // Untuk aksi setelah pilih menu
        pilihMenu(event, index) {
            this.form.menu[index].id = event.id
            this.form.menu[index].harga_satuan = event.harga
        },

        // Untuk menginput jumlah pesanan
        inputJumlahPesanan(event, index) {
            this.form.menu[index].harga_pesanan = event * this.form.menu[index].harga_satuan

            this.hitungTotalHarga()
        },

        // Untuk menghitung total harga
        hitungTotalHarga() {
            let total_harga = 0

            this.form.menu.map(menu => {
                total_harga += menu.harga_pesanan
            })

            this.form.total_harga = total_harga
        },

        // Untuk menyimpan data
        onSubmit(event) {
            event.preventDefault()
            axios({
                url: '/transaksi',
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

<style scoped>
.custom-select {
    width: 100%;
    height: 35px;
    box-shadow: 0px 1px 2px 0 rgb(0 0 0 / 10%);
    -moz-border-radius: 2px;
    border-radius: 2px;
    border-color: #eaeaea;
    background-color: #fcfcfc;
    padding-left: 10px;
}
</style>