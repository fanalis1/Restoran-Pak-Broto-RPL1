<template>
    <div>
        <div class="row">
            <div class="col-md-3">
                <b-form-input :id="`search-transaksi`" type="text" v-model="search" placeholder="Cari..."></b-form-input>
            </div>
            <div class="col-md-8"></div>
            <div class="col-md-1">
                <b-form-select v-model="perPage" class="form-control">
                    <b-form-select-option value="5">5</b-form-select-option>
                    <b-form-select-option value="10">10</b-form-select-option>
                    <b-form-select-option value="20">20</b-form-select-option>
                    <b-form-select-option value="50">50</b-form-select-option>
                </b-form-select>
            </div>
        </div>

        <br />

        <div class="row">
            <div class="col-md-12">
                <b-table
                    id="table-transaksi"
                    striped hover
                    :fields="fields"
                    :items="items"
                    :sort-by.sync="sortBy"
                    :sort-desc.sync="sortDesc"
                >
                    <template #cell(index)="data">
                        {{ data.index + page.from }}
                    </template>
                    <template #cell(nama_pelanggan)="data">
                        {{ data.item.nama_pelanggan }}
                    </template>
                    <template #cell(total_harga)="data">
                        {{ data.item.total_harga }}
                    </template>
                    <template>
                        In Progress
                    </template>
                    <template #cell(created_at)="data">
                        {{ data.item.created_at | moment('DD MMM YYYY HH:mm:ss') }}
                    </template>
                    <template #cell(aksi)="data">
                        <b-button :href="`/transaksi/` + data.item.no_transaksi + `/detail`" variant="warning" size="sm">Detail</b-button>
                    </template>
                </b-table>

                <div class="overflow-auto">
                    <b-pagination
                        v-model="currentPage"
                        :total-rows="totalRows"
                        :per-page="perPage"
                        aria-controls="table-transaksi"
                    ></b-pagination>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import _ from 'lodash'

export default {
    data() {
        return {
            items: [],
            fields: [
                { key: 'index', label: 'No', sortable: false },
                { key: 'nama_pelanggan', label: 'Nama Pelanggan', sortable: true },
                { key: 'total_harga', label: 'Total Harga', sortable: true },
                { key: 'status', label: 'Status', sortable: false },
                { key: 'created_at', label: 'Dibuat Pada', sortable: false },
                { key: 'aksi', label: 'Aksi', sortable: false }
            ],

            page: {
                from: 1,
                to: 10,
            },
            perPage: 10,
            currentPage: 1,
            totalRows: 1,
            sortBy: 'created_at',
            sortDesc: true,
            sortDirection: 'desc',
            search: '',
            status: 'in progress',
        }
    },
    props: ['data'],
    mounted() {
        this.getDataTransaksi(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
    },
    methods: {
        // Untuk mendapatkan data transaksi
        getDataTransaksi(search, sortBy, sortDesc, perPage, currentPage, status) {
            axios({
                url: '/transaksi',
                method: 'get',
                params: {
                    search,
                    sortBy,
                    sortDesc,
                    per_page: perPage,
                    page: currentPage,
                    status: status
                }
            }).then((response) => {
                this.items = response.data.data.data
                this.totalRows = response.data.data.total
                this.page.from = response.data.data.from
                this.page.to = response.data.data.to
            })
        },

        // // Untuk menghapus data transaksi
        // hapusTransaksi(id) {
        //     this.$swal({
        //         title: "Apakah anda yakin?",
        //         text: "Anda tidak bisa mengembalikan data transaksi yang akan dihapus",
        //         icon: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: "Ya, hapus!",
        //         cancelButtonText: "Tidak, batalkan!"
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             axios({
        //                 url: `/transaksi/${id}/delete`,
        //                 method: 'delete',
        //             }).then((response) => {
        //                 this.$swal({
        //                     title: "Dihapus",
        //                     text: "Data transaksi berhasil dihapus",
        //                     icon: "success"
        //                 })
        //                 this.getDataTransaksi(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        //             })
        //         }
        //     })
        // }
    },
    watch: {
        'search': _.debounce(function () {
            this.getDataTransaksi(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        }, 500),
        sortBy() {
            this.getDataTransaksi(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        },
        sortDesc() {
            this.getDataTransaksi(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        },
        perPage() {
            this.getDataTransaksi(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        },
        currentPage() {
            this.getDataTransaksi(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        }
    }
}
</script>

<style>
.pagination {
    margin-top: .5rem;
    margin-bottom: .5rem;
    display: flex;
    padding-left: 0;
    list-style: none;
    border-radius: .25rem;
}

.page-link {
    width: 30px;
    height: 35px;
    border-color: #dee2e6;
    background-color: #fff;
}

.active > .page-link {
    background-color: #007bff;
    color: #fff
}
</style>