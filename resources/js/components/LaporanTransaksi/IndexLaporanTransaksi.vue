<template>
    <div>
        <b-card no-body>
            <b-tabs pills card v-model="status">
                <b-tab title="Harian">
                    <TabelHarian v-if="status == 0" :data="data" />
                </b-tab>
                <b-tab title="Mingguan">
                    <TabelMingguan v-if="status == 1" :data="data" />
                </b-tab>
                <b-tab title="Bulanan">
                    <TabelBulanan v-if="status == 2" :data="data" />
                </b-tab>
            </b-tabs>
        </b-card>
    </div>
</template>

<script>
import TabelHarian from './Tabel/TabelHarian'
import TabelMingguan from './Tabel/TabelMingguan'
import TabelBulanan from './Tabel/TabelBulanan'

export default {
    components: {
        TabelHarian,
        TabelMingguan,
        TabelBulanan
    },
    props: ['data'],
    data() {
        return {
            status: 0,
        }
    },
}
</script>