<template>
    <div>
        <div class="row">
            <div class="col-md-3">
                <b-form-input :id="`search-pegawai`" type="text" v-model="search" placeholder="Cari..."></b-form-input>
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
                    id="table-pegawai"
                    striped hover
                    :fields="fields"
                    :items="items"
                    :sort-by.sync="sortBy"
                    :sort-desc.sync="sortDesc"
                >
                    <template #cell(index)="data">
                        {{ data.index + page.from }}
                    </template>
                    <template #cell(nip)="data">
                        {{ data.item.nip }}
                    </template>
                    <template #cell(nama)="data">
                        {{ data.item.nama }}
                    </template>
                    <template #cell(email)="data">
                        {{ data.item.email }}
                    </template>
                    <template #cell(no_telp)="data">
                        {{ data.item.no_telp }}
                    </template>
                    <template #cell(aksi)="data">
                        <b-button :href="`/pegawai/` + data.item.nip + `/edit`" variant="warning" size="sm">Edit</b-button>
                        <b-button @click="hapusPegawai(data.item.nip)" variant="danger" size="sm">Delete</b-button>
                    </template>
                </b-table>

                <div class="overflow-auto">
                    <b-pagination
                        v-model="currentPage"
                        :total-rows="totalRows"
                        :per-page="perPage"
                        aria-controls="table-pegawai"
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
                { key: 'nip', label: 'NIP', sortable: true },
                { key: 'nama', label: 'Nama', sortable: true },
                { key: 'email', label: 'Email', sortable: true },
                { key: 'no_telp', label: 'No. Telp', sortable: true },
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
        }
    },
    props: ['data'],
    mounted() {
        this.items = this.data.data
        this.totalRows = this.data.total
        this.page.from = this.data.from
        this.page.to = this.data.to
    },
    methods: {
        // Untuk mendapatkan data pegawai
        getDataPegawai(search, sortBy, sortDesc, perPage, currentPage) {
            axios({
                url: '/pegawai',
                method: 'get',
                params: {
                    search,
                    sortBy,
                    sortDesc,
                    per_page: perPage,
                    page: currentPage
                }
            }).then((response) => {
                this.items = response.data.data.data
                this.totalRows = response.data.data.total
                this.page.from = response.data.data.from
                this.page.to = response.data.data.to
            })
        },

        // Untuk menghapus data pegawai
        hapusPegawai(nip) {
            this.$swal({
                title: "Apakah anda yakin?",
                text: "Anda tidak bisa mengembalikan data pegawai yang akan dihapus",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Tidak, batalkan!"
            }).then((result) => {
                if (result.isConfirmed) {
                    axios({
                        url: `/pegawai/${nip}/delete`,
                        method: 'delete',
                    }).then((response) => {
                        this.$swal({
                            title: "Dihapus",
                            text: "Data pegawai berhasil dihapus",
                            icon: "success"
                        })
                        this.getDataPegawai(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
                    })
                }
            })
        }
    },
    watch: {
        'search': _.debounce(function () {
            this.getDataPegawai(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
        }, 500),
        sortBy() {
            this.getDataPegawai(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
        },
        sortDesc() {
            this.getDataPegawai(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
        },
        perPage() {
            this.getDataPegawai(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
        },
        currentPage() {
            this.getDataPegawai(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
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