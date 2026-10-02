<template>
    <div>
        <v-navigation-drawer v-model="drawer" :mini-variant="mini" clipped fixed app>
            <v-list class="pa-1">
                <v-list-item v-if="mini" @click.stop="mini = !mini">
                    <v-list-item-content>
                        <v-icon>mdi-chevron-right</v-icon>
                    </v-list-item-content>
                </v-list-item>

                <v-list-item tag="div" v-if="!mini">

                    <v-list-item-content>
                        <v-list-item-title>CTC</v-list-item-title>
                    </v-list-item-content>

                    <v-list-item-action>
                        <v-btn icon @click.stop="mini = !mini">
                            <v-icon>mdi-chevron-left</v-icon>
                        </v-btn>
                    </v-list-item-action>
                </v-list-item>

                <v-divider></v-divider>

                <v-list-item v-for="item in getPermisos" :key="item.name" :to="{path:item.path}">

                    <v-tooltip right>
                        <template v-slot:activator="{ on }">

                            <v-list-item-action v-on="on">
                                <v-icon>{{item.icon}}</v-icon>
                            </v-list-item-action>

                            <v-list-item-content v-on="on">
                                <v-list-item-title>{{ item.text }}</v-list-item-title>
                            </v-list-item-content>

                        </template>
                        <span>{{ item.text }}</span>
                    </v-tooltip>

                </v-list-item>
                <v-divider></v-divider>
            </v-list>
        </v-navigation-drawer>

        <v-app-bar app fixed clipped-left dark color="entidad">
            <v-app-bar-nav-icon class="white--text" @click.stop="drawer = !drawer">
                <v-icon>mdi-menu</v-icon>
            </v-app-bar-nav-icon>
            <img :src="logo" style="width:200px" />
            <v-spacer></v-spacer>
            <v-toolbar-title class="white--text body-1">{{ (name)?name:'' }}</v-toolbar-title>
            <v-avatar :tile="false" :size="40" color="#FFCB00" class="ml-3">
                <!-- <img :src="avatar" /> -->
                <span class="white--text headline">{{ (name)?name.substring(0, 1):'' }}</span>
            </v-avatar>

            <v-menu offset-y>
                <template v-slot:activator="{ on }">
                    <v-btn dark icon v-on="on">
                        <v-icon>mdi-dots-vertical</v-icon>
                    </v-btn>
                </template>
                <v-list>
                    <v-list-item v-on:click.prevent="logout">
                        <v-list-item-title>
                            <v-icon>mdi-exit-run</v-icon>Salir
                        </v-list-item-title>
                    </v-list-item>
                    <v-list-item v-on:click.prevent="showModalCabiarPassword=true" v-show="true">
                        <v-list-item-title>
                            <v-icon>mdi-lock</v-icon>Cambiar contraseña
                        </v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
        </v-app-bar>

        <v-main>
            <transition name="fade">
                <router-view></router-view>
            </transition>
        </v-main>

        <v-footer app fixed>
            <span>Copyright © 2020 <a href="#">CTC</a> Todos los derechos reservados.</span>
            <v-divider></v-divider><span>Versión 1.0.0</span>
        </v-footer>

        <v-dialog v-model="showModalCabiarPassword" max-width="500px" persistent>
            <v-card>
                <v-card-title class="headline grey lighten-2" primary-title>Contraseña</v-card-title>

                <v-card-text>
                    <v-form v-model="validFormCambioPassword" ref="formCambioPassword" lazy-validation>
                        <v-container grid-list-md>
                            <v-layout row wrap>
                                <v-flex xs12>
                                    <v-text-field v-model="auth.password" label="Contraseña nueva" :append-icon="icon"
                                        @click:append="() => (password_visible = !password_visible)"
                                        :type="!password_visible ? 'password' : 'text'" :rules="rules">
                                    </v-text-field>
                                </v-flex>
                                <v-flex xs12>
                                    <strong>Seguridad de la contraseña:</strong><br>
                                    Usa al menos 8 caracteres. No uses una contraseña de otro sitio ni algo demasiado
                                    obvio.
                                </v-flex>
                                <v-flex xs12>
                                    <v-text-field v-model="auth.password_confirmation"
                                        label="Confirma la nueva contraseña" :append-icon="icon"
                                        @click:append="() => (password_visible = !password_visible)"
                                        :type="!password_visible ? 'password' : 'text'"
                                        :rules="[passwordConfirmationRule]">
                                    </v-text-field>
                                </v-flex>
                            </v-layout>
                        </v-container>
                    </v-form>
                </v-card-text>

                <v-divider></v-divider>

                <v-card-actions class="text-right">
                    <v-btn depressed outlined @click="showModalCabiarPassword=false">Cerrar</v-btn>
                    <v-btn color="entidad" dark @click="cambiarPassword">Cambiar la contraseña</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

    </div>
</template>

<script>
    import { mapGetters } from 'vuex';
    import Ls from '../../services/ls'
    export default {
        name: "App",
        data() {
            return {
                name: null,
                logo: `${baseURL}/public/img/logo_callao_escudo.png`,
                drawer: true,
                mini: true,
                tile: false,
                permisos: [],
                rol: null,
                showModalCabiarPassword: false,
                auth: {
                    password: null,
                    password_confirmation: null
                },
                validFormCambioPassword: false,
                rules: [
                    v => !!v || 'Campo requerido.',
                ],
                password_visible: false,
            }
        },
        mounted() {
            // let user = Ls.get("user");
            // let rol = Ls.get("rol");
            let user = this.getUser.name
            let rol = this.getUser.role
            this.name = user
            this.rol = rol
        },
        computed: {
            ...mapGetters({
                getPermisos: "auth/getPermisos",
                getUser: "auth/getUser",
            }),
            icon() {
                return this.password_visible ? "mdi-eye" : "mdi-eye-off";
            },
            passwordConfirmationRule() {
                return () => (this.auth.password === this.auth.password_confirmation) || 'La contraseña debe coincidir.'
            },
        },
        methods: {
            logout() {
                axios.post('/api/auth/logout')
                    .then(response => {
                        Ls.clear()
                        this.$router.push({
                            path: '/'
                        });
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            cambiarPassword() {
                if (this.$refs.formCambioPassword.validate()) {
                    axios.post('/api/auth/changePassword', this.auth)
                        .then(response => {
                            Ls.clear()
                            this.$router.push({
                                path: '/'
                            });
                        })
                        .catch(error => {
                            alert(error)
                        });
                }
            }
        }
    }
</script>

<style lang="scss" scoped>

</style>
