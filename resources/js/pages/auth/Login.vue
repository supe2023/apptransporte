<template>
    <v-main>
        <v-container fluid fill-height v-bind:style='{ backgroundImage: "url(" + fondo + ")"}' class="bg-image">
            <v-layout align-center justify-center>
                <v-flex xs12>
                    <v-row>
                        <v-col cols="12" md="6" offset-md="3">

                            <v-card>
                                <v-card-title style="background-color:#002940;color:white">
                                    LOGIN <strong></strong>
                                </v-card-title>
                                <v-card-text>
                                    <v-form v-model="valid" ref="form" lazy-validation>
                                        <v-row>
                                            <v-col cols="12" sm="3"
                                                class="d-flex align-center justify-center d-sm-none">
                                                <img :src="logo" style="width:50%" />
                                            </v-col>

                                            <v-col cols="12" sm="7">
                                                <v-row no-gutters class="mt-3">
                                                    <v-col cols="12">
                                                        <v-text-field v-model="
                                                                        auth.username
                                                                    " prepend-inner-icon="mdi-account"
                                                            label="Ingrese su usuario" type="text" color="controlForm"
                                                            :rules="
                                                                        rules
                                                                    " required outlined shaped dense>
                                                        </v-text-field>
                                                    </v-col>
                                                </v-row>
                                                <v-row no-gutters>
                                                    <v-col cols="12">
                                                        <v-text-field v-model="
                                                                        auth.password
                                                                    " label="Ingrese su contraseña"
                                                            prepend-inner-icon="mdi-lock" :append-icon="
                                                                        icon
                                                                    " @click:append="
                                                                        () =>
                                                                            (password_visible = !password_visible)
                                                                    " :type="
                                                                        !password_visible
                                                                            ? 'password'
                                                                            : 'text'
                                                                    " color="controlForm" :rules="
                                                                        rules
                                                                    " required v-on:keyup.enter="
                                                                        login
                                                                    " outlined shaped dense>
                                                        </v-text-field>
                                                    </v-col>
                                                </v-row>
                                            </v-col>

                                            <v-col cols="12" sm="5"
                                                class="align-center justify-center d-none d-sm-flex">
                                                <img :src="logo"
                                                    :style="{width:$vuetify.breakpoint.xsOnly?'50%':'35%'}" />
                                            </v-col>
                                        </v-row>
                                    </v-form>
                                </v-card-text>
                                <!-- <v-card-actions> -->
                                <v-row no-gutters>
                                    <v-col cols="12" sm="4" offset-sm="3">
                                        <v-btn block color="entidad" dark @click.prevent="login">Iniciar
                                            sesi&oacute;n</v-btn>
                                    </v-col>
                                </v-row>
                                <v-row>
                                    <v-col cols="12" sm="4" offset-sm="3" class="text-center">
                                        <!-- <router-link
                                                    :to="{
                                                        name: 'reset-password'
                                                    }"
                                                    >Olvide mi
                                                    contraseña</router-link
                                                > -->
                                    </v-col>
                                </v-row>
                                <!-- </v-card-actions> -->
                            </v-card>
                        </v-col>
                    </v-row>
                </v-flex>
            </v-layout>
        </v-container>

        <v-dialog v-model="showLoader" persistent width="300">
            <v-card dark>
                <v-card-text>
                    Por favor espere...
                    <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
                </v-card-text>
            </v-card>
        </v-dialog>
    </v-main>

</template>

<script>
    import Ls from '../../services/ls';
    import { mapActions } from 'vuex';

    export default {
        name: "Login",
        data() {
            return {
                rules: [v => !!v || "Campo reqerido."],
                valid: false,
                password_visible: false,
                auth: {
                    username: null,
                    password: null
                },
                logo: `${baseURL}/public/img/logo_callao_nuevo.png`,
                fondo: `${baseURL}/public/img/fondoNuevo.png`,
                showLoader: false
            };
        },
        mounted() {
            // inicio sesión  ?
            const access_token = Ls.get("access_token"); //recupero el access_token
            if (access_token) {
                //redirecciono al home
                this.$router.push({
                    path: "/app/home"
                });
            }
        },
        computed: {
            icon() {
                return this.password_visible ? "mdi-eye" : "mdi-eye-off";
            }
        },
        methods: {
            ...mapActions({
                submit: "auth/login"
            }),
            login() {
                let self = this;
                if (self.$refs.form.validate()) {
                    self.submit(self.auth);
                }
            }
        }
    };
</script>

<style>
    .bg-image {
        background-repeat: no-repeat;
        background-position: center center;
        background-attachment: fixed;
        background-size: cover;
    }
</style>
