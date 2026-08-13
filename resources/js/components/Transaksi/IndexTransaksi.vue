<template>
    <div>
        <b-card no-body>
            <b-tabs pills card v-model="status" v-if="user.jabatan == 'admin'">
                <b-tab title="Waiting">
                    <TabelWaiting v-if="status == 0" :data="data" />
                </b-tab>
                <b-tab title="In Progress">
                    <TabelInProgress v-if="status == 1" :data="data" />
                </b-tab>
                <b-tab title="Paid">
                    <TabelPaid v-if="status == 2" :data="data" />
                </b-tab>
                <b-tab title="Void">
                    <TabelVoid v-if="status == 3" :data="data" />
                </b-tab>
            </b-tabs>
            <b-tabs pills card v-model="status" v-else-if="user.jabatan == 'pelayan'">
                <b-tab title="Waiting">
                    <TabelWaiting v-if="status == 0" :data="data" />
                </b-tab>
                <b-tab title="In Progress">
                    <TabelInProgress v-if="status == 1" :data="data" />
                </b-tab>
                <b-tab title="Void">
                    <TabelVoid v-if="status == 2" :data="data" />
                </b-tab>
            </b-tabs>
            <b-tabs pills card v-model="status" v-else-if="user.jabatan == 'kasir'">
                <b-tab title="In Progress">
                    <TabelInProgress v-if="status == 0" :data="data" />
                </b-tab>
                <b-tab title="Paid">
                    <TabelPaid v-if="status == 1" :data="data" />
                </b-tab>
            </b-tabs>
        </b-card>
    </div>
</template>

<script>
import TabelWaiting from './Tabel/TabelWaiting';
import TabelInProgress from './Tabel/TabelInProgress';
import TabelVoid from './Tabel/TabelVoid';
import TabelPaid from './Tabel/TabelPaid';

export default {
    components: {
        TabelWaiting,
        TabelInProgress,
        TabelVoid,
        TabelPaid,
    },
    props: ['data', 'user'],
    data() {
        return {
            status: 0,
        }
    }
}
</script>

<style>
li.nav-item > a.active {
    background-color: #186b94;
    color: #fff;
}
</style>