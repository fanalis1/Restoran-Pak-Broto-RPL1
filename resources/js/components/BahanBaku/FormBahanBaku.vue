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
                id="input-group-takaran"
                label="Takaran"
                label-for="input-takaran"
            >
                <b-form-input
                    id="input-takaran"
                    v-model="form.takaran"
                    type="number"
                    placeholder="Masukkan Takaran"
                    required
                ></b-form-input>
            </b-form-group>

            <b-form-group
                id="input-group-satuan-takaran"
                label="Satuan Takaran"
                label-for="input-satuan-takaran"
            >
                <b-form-input
                    id="input-satuan-takaran"
                    v-model="form.satuan_takaran"
                    type="text"
                    placeholder="Masukkan Satuan Takaran"
                    required
                ></b-form-input>
            </b-form-group>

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
                takaran: '',
                satuan_takaran: '',
            },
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
                    url: '/bahan-baku',
                    method: "post",
                    data: this.form
                }).then((res) => {
                    if (res.status == 200) {
                        window.location.href='/bahan-baku'
                    }
                })
            } else {
                axios({
                    url: `/bahan-baku/${this.form.id}/update`,
                    method: "post",
                    data: this.form
                }).then((res) => {
                    if (res.status == 200) {
                        window.location.href='/bahan-baku'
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