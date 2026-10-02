<template>
    <div>
        <v-dialog :value="dialog" persistent width="60%">
            <v-card>
                <center><v-btn class="my-1" @click="$emit('close')" color="entidad" dark>Cerrar Galería</v-btn></center>
                <v-card-text class="pb-0">

                    <v-form v-model="validForm" ref="form" lazy-validation>
                        <v-row>
                            <v-col cols="12" class="pt-0">
                                <v-card>
                                    <v-card-text>                                                                   

                                        <v-row no-gutters>
                                            <v-col cols="12" md="5">
                                                <v-select v-model="model.cod_orden" :items="tiposImagen"
                                                    item-text="descripcion" item-value="itemgrupo"
                                                    label="Tipo imagen" outlined dense :rules="rules">
                                                </v-select>
                                            </v-col>
                                            <v-col cols="12" md="5" class="pl-1">
                                                <v-file-input label="Imagen" :rules="rules" dense outlined
                                                    accept="image/*" v-model="model.imagen"
                                                    show-size truncate-length="15"></v-file-input>
                                            </v-col>
                                            <v-col xs12 md="2" class="pl-1">
                                                <v-btn @click="store()" color="entidad" dark>GRABAR
                                                </v-btn>                                                
                                            </v-col>
                                        </v-row>                                      
                                    </v-card-text>
                                </v-card>
                            </v-col>               
                        </v-row>
                    </v-form>

                    <v-row>
                        <v-col cols="4" v-if="data.length>0" v-for="item in data" v-bind:key="item.itemimagen">
                            <v-card>
                                <center>
                                <img alt="no disponible" style="margin-top:5px" :src="urlImg+item.nombreimagen" height="150" width="200"/> 
                                </center>                               
                                <v-card-subtitle>
                                    {{ (item.parametro)?item.parametro.descripcion:'' }}
                                </v-card-subtitle>
                                <v-card-actions>
                                    <center>
                                    <v-btn icon @click="verImagen(item)">
                                        <v-icon>mdi-eye</v-icon>
                                    </v-btn>
                                     <v-btn icon @click="eliminarImagen(item)">
                                        <v-icon>mdi-delete</v-icon>
                                    </v-btn>
                                    </center>
                                </v-card-actions>
                            </v-card>                            
                        </v-col>
                        <v-col cols="12" v-if="data.length==0">
                            <v-alert class="mt-2" dense type="info">
                                    No hay resultados.
                                </v-alert>
                        </v-col>
                    </v-row>                   
                </v-card-text>
            </v-card>
        </v-dialog>

        <v-dialog v-model="showErros" max-width="30%" persistent>
                <v-card>
                    <v-card-title class="headline grey lighten-2" primary-title>
                        ¡Atenci&oacute;n!
                    </v-card-title>

                    <v-card-text>
                        <div v-if="errores">
                          <ul  v-for="error in errores"
                                v-bind:key="error">
                            <li> {{ error }}</li>
                          </ul>                            
                        </div>
                    </v-card-text>

                    <v-divider></v-divider>

                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="primary" text @click="showErros=false"
                            >Ok</v-btn
                        >                        
                    </v-card-actions>
                </v-card>
            </v-dialog>

    </div>
</template>

<script>
    export default {
        props: ['iteminternado', 'dialog'],
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "Campo requerido."],
                data: [],
                urlImg: `${baseURL}` + '/storage/app/public/img/depositoImagen/',
                model: {
                    iteminternado: null,
                    cod_orden: null,
                    imagen: null
                },
                tiposImagen: [],
                showErros: false,
                errores: []
            }
        },
        mounted() {
            this.model.iteminternado = this.iteminternado
            this.index();
            this.getTiposImagen();
        },
        methods: {
            index() {
                let params = {
                    iteminternado: this.iteminternado
                }
                axios.get('api/deposito/depositoImagen', {
                        params: params
                    })
                    .then(response => {                    
                        this.data = response.data
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            verImagen(item){
                window.open(`${baseURL}` + '/storage/app/public/img/depositoImagen/'+item.nombreimagen);
            },
            store() {
                let self = this;

                if (self.$refs.form.validate()) {

                    let formData = new FormData();

                    formData.append("iteminternado", this.model.iteminternado);
                    formData.append("cod_orden", this.model.cod_orden);
                    formData.append("imagen", this.model.imagen);                                        

                    axios
                        .post("api/deposito/depositoImagen", formData)
                        .then(response => {
                            this.model.cod_orden = null
                            this.model.imagen=null;                  
                            this.index()
                        })
                        .catch(e => {
                            if(e.response.status==422){
                                
                                let errors = Object.values(e.response.data.error);
                                this.errores = errors.flat();
                                this.showErros = true                                
                            }
                        });
                }
            },
            eliminarImagen(item){
                axios
                        .delete("api/deposito/depositoImagen/"+item.itemimagen)
                        .then(response => {                                             
                            this.index()
                        })
                        .catch(error => {
                            console.log(e)
                        });
            },
            getTiposImagen() {
                let params = {
                    grupodatos: 'REQULI'
                }

                axios
                    .get("api/deposito/parametros",{params:params})
                    .then(response => {
                        this.tiposImagen = response.data.data;
                    })
                    .catch(e => {
                        console.log(e);
                    });
            },
        }

    }
</script>

<style lang="scss" scoped>

</style>