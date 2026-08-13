<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <b-button style="float: right" variant="primary" @click="importStockOpname()">Import</b-button>
                <b-button style="float: right; margin-right: 5px" variant="primary" href="/laporan-stock-opname/export-template" @click="exportStockOpnameTemplate()">Export</b-button>
            </div>
        </div>

        <br />
        <br />

        <div class="row">
            <div class="col-md-3"></div>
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
                    id="table-laporan-stock-opname"
                    striped hover
                    :fields="fields"
                    :items="items"
                    :sort-by.sync="sortBy"
                    :sort-desc.sync="sortDesc"
                >
                    <template #cell(index)="data">
                        {{ data.index + page.from }}
                    </template>
                    <template #cell(pegawai)="data">
                        {{ data.item.pegawai.nama }}
                    </template>
                    <template #cell(file)="data">
                        {{ data.item.file }}
                    </template>
                    <template #cell(created_at)="data">
                        {{ data.item.created_at | moment("DD MMM YYYY HH:mm:ss") }}
                    </template>
                    <template #cell(aksi)="data">
                        <b-button :href="'/laporan-stock-opname/' + data.item.id + '/download-detail'" variant="info" size="sm">Download</b-button>
                    </template>
                </b-table>

                <div class="overflow-auto">
                    <b-pagination
                        v-model="currentPage"
                        :total-rows="totalRows"
                        :per-page="perPage"
                        aria-controls="table-laporan-stock-opname"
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
                { key: 'pegawai', label: 'Nama Pegawai', sortable: false },
                { key: 'file', label: 'File', sortable: false },
                { key: 'created_at', label: 'Terbuat Pada', sortable: false },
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
        // Untuk mendapatkan data laporan stock opname
        getDataLaporanStockOpname(search, sortBy, sortDesc, perPage, currentPage) {
            axios({
                url: '/laporan-stock-opname',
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

        // Untuk import laporan stock opname
        importStockOpname() {
            this.$swal({
                title: 'Select excel',
                input: 'file',
                inputAttributes: {
                    accept: 'file/xlsx',
                    'aria-label': 'Upload your excel data'
                },
                showLoaderOnConfirm: true,
                showCancelButton: true,
                cancelButtonColor: '#d33',
                preConfirm: (stock) => {
                    let formData = new FormData();
                    formData.append('file', stock);
                    return axios.post('/laporan-stock-opname/import-excel', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    }).then((response) => {
                        if(response.data != '') {
                            window.location.href = '/laporan-stock-opname/export-excel-failure'
                            this.errorData = true
                        } else {
                            this.errorData = false
                        }
                        axios.get('/laporan-stock-opname')
                        .then((res) => {
                            this.collection = res.data.data.data
                            return true
                        })
                    })
                },
                allowOutsideClick: () => !this.$swal.isLoading()
            }).then((result) => {
                if (this.errorData == 'none') {
                    this.$swal({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        type: 'error',
                        title: 'You must send the file excel'
                    })
                } else 
                if (this.errorData == false) {
                    this.$swal({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        type: 'success',
                        title: 'Data Stock Opname has been saved'
                    })
                } else if (this.errorData == true) {
                    this.$swal({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        type: 'error',
                        title: 'There is some error when import excel'
                    })
                }
                this.getDataLaporanStockOpname(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
            })
        },
    },
    watch: {
        'search': _.debounce(function () {
            this.getDataLaporanStockOpname(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
        }, 500),
        sortBy() {
            this.getDataLaporanStockOpname(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
        },
        sortDesc() {
            this.getDataLaporanStockOpname(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
        },
        perPage() {
            this.getDataLaporanStockOpname(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
        },
        currentPage() {
            this.getDataLaporanStockOpname(this.search, this.sortBy, this.sortDesc, this.perPage, this.currentPage)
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