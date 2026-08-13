<template>
    <div>
        <b-form @submit="onSubmit">
            <b-form-group
                id="input-group-password"
                label="Password"
                label-for="input-password"
            >
                <b-form-input
                    id="input-password"
                    v-model="form.password"
                    type="password"
                    placeholder="Masukkan Password"
                    required
                ></b-form-input>
            </b-form-group>

            <b-form-group
                id="input-group-konfirmasi-password"
                label="Konfirmasi Password"
                label-for="input-konfirmasi-password"
            >
                <b-form-input
                    id="input-konfirmasi-password"
                    v-model="form.password_confirmation"
                    type="password"
                    placeholder="Masukkan Konfirmasi Password"
                    required
                ></b-form-input>
            </b-form-group>

            <b-button type="submit" variant="primary" style="float: right">Simpan</b-button>
        </b-form>
    </div>
</template>

<script>
export default {
    props: ['data'],
    data() {
        return {
            form: {
                password: '',
                password_confirmation: '',
            }
        }
    },
    methods: {
        onSubmit(event) {
            event.preventDefault()
            axios({
                url: `/change-password/${this.data.nip}/save`,
                method: "post",
                data: this.form
            }).then((res) => {
                if (res.status == 200) {
                    window.location.href='/pegawai'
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