<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <b-button :href="'/laporan-transaksi/download-mingguan?startDate=' + changeFormatDate(startDate) + '&endDate=' + changeFormatDate(endDate)" style="float: right" variant="primary">Download Laporan</b-button>
            </div>
        </div>

        <br />

        <div class="row">
            <div class="col-md-3">
                <date-picker 
                    v-model="startDate" 
                    @input="searchDate($event)"
                    :disabled-date="disableAfterYesterday"
                ></date-picker>
            </div>
            <div class="col-md-3">
                <date-picker 
                    v-model="endDate" 
                    disabled
                ></date-picker>
            </div>
            <div class="col-md-5"></div>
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
                        Paid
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
        var currentDate = new Date();
        var firstDay = new Date(currentDate.setDate(currentDate.getDate() - currentDate.getDay()));
        var lastDay = new Date(currentDate.setDate(currentDate.getDate() - currentDate.getDay() + 7));
        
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

            startDate: firstDay,
            endDate: lastDay,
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
            status: 'mingguan',
        }
    },
    props: ['data'],
    mounted() {
        this.getDataLaporanTransaksi(this.startDate, this.endDate, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
    },
    methods: {
        // Untuk mendisable date sesudah kemarin
        disableAfterYesterday(date) {
            let day = date.getDay()

            return day != 0 || date > new Date()
        },

        // Untuk mengubah format tanggal
        changeFormatDate(date) {
            return new Date(date).getFullYear() + "-" + (new Date(date).getMonth() + 1) + "-" + new Date(date).getDate()
        },

        // Untuk mencari berdasarkan tanggal
        searchDate(event) {
            var selectedDate = new Date(event);
            var lastDay = new Date(selectedDate.setDate(selectedDate.getDate() - selectedDate.getDay() + 7));

            this.endDate = lastDay

            this.getDataLaporanTransaksi(event, this.endDate, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        },

        // Untuk mendapatkan data transaksi
        getDataLaporanTransaksi(startDate, endDate, sortBy, sortDesc, perPage, currentPage, status) {
            axios({
                url: '/laporan-transaksi',
                method: 'get',
                params: {
                    startDate,
                    endDate,
                    sortBy,
                    sortDesc,
                    per_page: perPage,
                    page: currentPage,
                    status
                }
            }).then((response) => {
                this.items = response.data.data.data
                this.totalRows = response.data.data.total
                this.page.from = response.data.data.from
                this.page.to = response.data.data.to
            })
        },
    },
    watch: {
        'search': _.debounce(function () {
            this.getDataLaporanTransaksi(this.startDate, this.endDate, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        }, 500),
        sortBy() {
            this.getDataLaporanTransaksi(this.startDate, this.endDate, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        },
        sortDesc() {
            this.getDataLaporanTransaksi(this.startDate, this.endDate, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        },
        perPage() {
            this.getDataLaporanTransaksi(this.startDate, this.endDate, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
        },
        currentPage() {
            this.getDataLaporanTransaksi(this.startDate, this.endDate, this.sortBy, this.sortDesc, this.perPage, this.currentPage, this.status)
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