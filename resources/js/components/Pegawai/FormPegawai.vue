<template>
    <div>
        <b-form @submit="onSubmit">
            <b-form-group
                id="input-group-nip"
                label="NIP"
                label-for="input-nip"
            >
                <b-form-input
                    id="input-nip"
                    v-model="form.nip"
                    type="text"
                    placeholder="Masukkan NIP"
                    required
                    minlength="8"
                    maxlength="8"
                    :readonly="this.isEdit == true"
                ></b-form-input>
            </b-form-group>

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
                id="input-group-telp"
                label="No. Telepon"
                label-for="input-telp"
            >
                <b-form-input
                    id="input-telp"
                    v-model="form.no_telp"
                    type="text"
                    placeholder="Masukkan No. Telepon"
                    required
                ></b-form-input>
            </b-form-group>

            <b-form-group
                id="input-group-alamat"
                label="Alamat"
                label-for="input-alamat"
            >
                <b-form-textarea
                    id="input-alamat"
                    v-model="form.alamat"
                    type="text"
                    placeholder="Masukkan Alamat"
                    required
                    rows="3"
                    max-rows="6"
                ></b-form-textarea>
            </b-form-group>

            <b-form-group
                id="input-group-jabatan"
                label="Jabatan"
                label-for="input-jabatan"
            >
                <b-form-select
                    id="input-jabatan"
                    v-model="form.jabatan"
                    :options="listJabatan"
                    placeholder="Pilih Jabatan"
                    required
                ></b-form-select>
            </b-form-group>

            <b-form-group
                id="input-group-email"
                label="E-mail"
                label-for="input-email"
            >
                <b-form-input
                    id="input-email"
                    v-model="form.email"
                    type="email"
                    placeholder="Masukkan E-mail"
                    required
                ></b-form-input>
            </b-form-group>

            <div v-if="!this.isEdit">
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
            </div>

            <b-button type="submit" variant="primary" style="float: right">Simpan</b-button>
            <b-button type="button" variant="warning" :href="'/pegawai/' + this.form.nip + '/change-password'" style="float: right; margin-right: 5px">Ubah Password</b-button>
        </b-form>
    </div>
</template>

<script>
export default {
    props: ['isEdit', 'data'],
    data() {
        return {
            form: {
                nip: '',
                nama: '',
                no_telp: '',
                alamat: '',
                jabatan: 'admin',
                email: '',
                password: '',
                password_confirmation: '',
            },
            listJabatan: [
                {
                    text: 'Admin',
                    value: 'admin'
                },
                {
                    text: 'Koki',
                    value: 'koki'
                },
                {
                    text: 'Kasir',
                    value: 'kasir'
                },
                {
                    text: 'Pelayan',
                    value: 'pelayan'
                },
                {
                    text: 'Pantry',
                    value: 'pantry'
                }
            ]
        }
    },
    mounted() {
        if (this.isEdit) {
            this.form = this.data
        }
    },
    methods: {
        onSubmit(event) {
            event.preventDefault()
            if (!this.isEdit) {
                axios({
                    url: '/pegawai',
                    method: "post",
                    data: this.form
                }).then((res) => {
                    if (res.status == 200) {
                        window.location.href='/pegawai'
                    }
                })
            } else {
                axios({
                    url: `/pegawai/${this.form.nip}/update`,
                    method: "post",
                    data: this.form
                }).then((res) => {
                    if (res.status == 200) {
                        window.location.href='/pegawai'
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