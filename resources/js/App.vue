<template>
    <div>
        <v-app>
            <router-view></router-view>

            <v-overlay :value="getLoader">
                <v-dialog v-model="getLoader" persistent width="300">
                    <v-card dark>
                        <v-card-text>
                            Por favor espere...
                            <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
                        </v-card-text>
                    </v-card>
                </v-dialog>
            </v-overlay>

            <v-dialog v-model="error" max-width="30%" persistent>
                <v-card>
                    <v-card-title class="headline grey lighten-2" primary-title>
                        ¡Atenci&oacute;n!
                    </v-card-title>

                    <v-card-text>
                        <div v-if="errores">
                            <ul v-for="error in errores" v-bind:key="error">
                                <li> {{ error }}</li>
                            </ul>
                        </div>
                    </v-card-text>

                    <v-divider></v-divider>

                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="primary" text @click="hideError()">Ok</v-btn>                       
                    </v-card-actions>
                </v-card>
            </v-dialog>


            <v-snackbar v-model="snackbar" :bottom="false" :left="false" :multi-line="true" :right="true"
                :timeout="timeout" :top="true" :vertical="false" :color="getSnackbar.color || color">
                {{ getSnackbar.text || text}}
                <v-btn dark text @click.prevent="hideSnackbar">Cerrar</v-btn>
            </v-snackbar>

            <v-dialog v-model="alert" persistent width="600">
                <v-alert border="left" :color="getAlert.color || colorAlertDefault" prominent :type="getAlert.type || type" class="mb-0">
                    <v-row align="center">
                        <v-col class="grow">
                            <span> {{ getAlert.text || text }}</span>
                        </v-col>
                        <v-col class="shrink">
                            <v-btn @click="closeAlert()">OK</v-btn>                            
                        </v-col>
                    </v-row>
                </v-alert>
            </v-dialog>
        </v-app>
    </div>
</template>

<script>
    import {
        createNamespacedHelpers
    } from "vuex";

    import Ls from './services/ls'
    const {
        mapGetters,
        mapActions
    } = createNamespacedHelpers("util");

    export default {
        name: "App",
        data() {
            return {
                timeout: 5000,
                text: "!Su operación se ha realizado con exíto!",
                color: "success",
                colorAlertDefault: '#1A4A84',
                type: 'info',
                showBtnOk: false,
                showBtnOkCerrarSesion: false,
                showError:false,
            };
        },
        computed: {
            ...mapGetters(["getLoader", "getError", "getSnackbar", "getAlert"]),
             error: {
                get() {
                    return this.getError.status;
                },
                set(value) {
                    this.$store.commit("util/hideError");
                }
            },
            snackbar: {
                get() {
                    return this.getSnackbar.status;
                },
                set(value) {
                    this.$store.commit("util/hideSnackbar");
                }
            },
            alert: {
                get() {
                    return this.getAlert.status;
                },
                set(value) {
                    this.$store.commit("util/hideAlert");
                }
            },
            errores() {
                let errors = null;    
                //console.log(this.getError.errors);         
                
                if (this.getError.errors!=null) {                    

                    //VALIDACIONES
                    if(this.getError.errors){
                        errors = Object.values(this.getError.errors.error);
                        errors = errors.flat();                                              
                        return errors;
                    }                                     
                }
                
                return errors;
            },            
        },
        methods: {
            ...mapActions([
                "hideError",
                "hideSnackbar",
                "hideAlert",
            ]),            
            closeAlert(){                
                if(this.getAlert.redirect!=null){                    
                    this.$router.push({name:this.getAlert.redirect})
                }else{
                    this.$router.go(-1);
                }                
                this.hideAlert();
            },
            login() {
                Ls.clear()                            
                window.location.href = document.getElementById('baseURL').value                
            }
        }
    };
</script>