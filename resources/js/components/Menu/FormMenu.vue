<template>
    <div>
        <b-form @submit="onSubmit">
            <b-form-group
                id="input-group-nama"
                label="Nama"
                label-for="input-nama"
            >
                <b-form-input
                    id="input-nama"
                    v-model="form.nama"
                    type="text"
                    placeholder="Masukkan Nama"
                    required
                ></b-form-input>
            </b-form-group>

            <b-form-group
                id="input-group-harga"
                label="Harga"
                label-for="input-harga"
            >
                <b-form-input
                    id="input-harga"
                    v-model="form.harga"
                    type="number"
                    placeholder="Masukkan Harga"
                    required
                ></b-form-input>
            </b-form-group>

            <b>Resep</b>
            <br />
            <br />
            <table id="table-form-menu" role="table" aria-busy="false" aria-colcount="5" class="table b-table table-striped table-hover">
                <thead role="rowgroup">
                    <tr>
                        <th role="columnheader" scope="col" aria-colindex="1">No</th>
                        <th role="columnheader" scope="col" aria-colindex="2">Nama</th>
                        <th role="columnheader" scope="col" aria-colindex="3">Takaran</th>
                        <th role="columnheader" scope="col" aria-colindex="4">Satuan Takaran</th>
                        <th role="columnheader" scope="col" aria-colindex="5">Aksi</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    <tr role="row" v-for="(resep, index) in form.resep" :key="index">
                        <td aria-colindex="1" role="cell">{{ index + 1 }}</td>
                        <td aria-colindex="2" role="cell">
                            <multiselect 
                                v-model="resep.nama" 
                                :options="listResep" 
                                track-by="id"
                                label="nama"
                                :allow-empty="false"
                                :multiple="false"
                                :searchable="true"
                                placeholder="Ketik untuk mencari..."
                                @input.native="cariBahanBaku($event)"
                                @select="pilihBahanBaku($event, index)"
                            ></multiselect>
                        </td>
                        <td aria-colindex="3" role="cell">
                            <b-form-input
                                :id="'input-takaran-' + index"
                                v-model="resep.takaran"
                                type="number"
                                placeholder="Masukkan Takaran"
                                step="any"
                                required
                            ></b-form-input>
                        </td>
                        <td aria-colindex="4" role="cell">
                            <b-form-input
                                :id="'input-satuan-takaran-' + index"
                                v-model="resep.satuan_takaran"
                                type="text"
                                readonly
                            ></b-form-input>
                        </td>
                        <td aria-colindex="5" role="cell">
                            <b-button type="button" variant="danger" v-if="form.resep.length > 1" @click="hapusResep(index)">Hapus</b-button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <b-button type="button" style="background-color: black; color: white" @click="tambahResep()">Tambah Resep</b-button>

            <br />
            <br />
            <br />

            <b-button type="submit" variant="primary" style="float: right">Simpan</b-button>
        </b-form>
    </div>
</template>

<script>
export default {
    props: ['isEdit', 'data'],
    data() {
        return {
            form: {
                nama: '',
                harga: '',
                resep: [
                    {
                        id: '',
                        nama: '',
                        takaran: 0,
                        satuan_takaran: '',
                    }
                ],
            },
            listResep: [],
        }
    },
    mounted() {
        if (this.isEdit) {
            this.form = this.data
        }
    },
    methods: {
        // Untuk menambah resep
        tambahResep() {
            this.form.resep.push({
                id: '',
                nama: '',
                takaran: 0,
                satuan_takaran: '',
            })
        },

        // Untuk menghapus resep
        hapusResep(index) {
            this.form.resep.splice(index, 1)
        },

        // Untuk mencari bahan baku
        cariBahanBaku(event) {
            axios({
                url: '/bahan-baku/get-data-bahan-baku',
                method: 'get',
                params: {
                    search: event.target.value
                }
            }).then((response) => {
                this.listResep = response.data
            })
        },

        // Untuk aksi setelah pilih bahan baku
        pilihBahanBaku(event, index) {
            // resep = JSON.parse(JSON.stringify(this.form.resep[index]))

            // console.log(event, resep)

            this.form.resep[index].id = event.id
            this.form.resep[index].satuan_takaran = event.satuan_takaran

            // this.form.resep[index] = resep
        },

        // Untuk menyimpan data
        onSubmit(event) {
            event.preventDefault()
            if (!this.isEdit) {
                axios({
                    url: '/menu',
                    method: "post",
                    data: this.form
                }).then((res) => {
                    if (res.status == 200) {
                        window.location.href='/menu'
                    }
                })
            } else {
                axios({
                    url: `/menu/${this.form.id}/update`,
                    method: "post",
                    data: this.form
                }).then((res) => {
                    if (res.status == 200) {
                        window.location.href='/menu'
                    }
                })
            }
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