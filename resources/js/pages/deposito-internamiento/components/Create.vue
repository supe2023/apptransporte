<template>
    <div>

        <v-tabs color="deep-purple accent-4" v-model="tab">
            <v-tab key="tab1">REGISTRAR INTERNAMIENTO</v-tab>
            <v-tab key="tab2">BOLETA INTERNAMIENTO</v-tab>
            <v-tab key="tab3">ACTA DE ENTREGA</v-tab>
        </v-tabs>

        <v-tabs-items v-model="tab">
            <v-tab-item key="tab1">
                 <v-form v-model="validForm" ref="form" lazy-validation>
            <v-row>
                <v-col cols="12" class="pt-0">
                    <v-card>
                        <v-card-text>

                            <!-- <v-row no-gutters class="py-2">
                                <p class="title font-weight-bold mb-0">Registrar internamiento</p>
                            </v-row>     -->

                            <v-row no-gutters>
                                <v-col cols="12" md="2">
                                    <v-select v-model="model.tipopapeleta" :items="tipoPapeletas"
                                        item-text="descripcion" item-value="id"
                                        label="Tipo papeleta" outlined dense :rules="rules">
                                    </v-select>
                                </v-col> 
                                <v-col cols="12" md="2" class="pl-1">
                                    <v-text-field type="number" v-model="model.papeleta" label="Papeleta" outlined
                                        dense :rules="rules"></v-text-field>
                                </v-col> 
                                <v-col cols="12" md="1" class="pl-1">
                                     <v-btn outlined @click="getDatosByPapeleta()"
                                        color="entidad" dark>BUSCAR
                                    </v-btn>
                                </v-col>
                                <v-col cols="12" md="2" class="pl-1">
                                    <!-- <v-select v-model="model.codigoinfraccion" :items="tipoInfracciones"
                                        item-text="descripcion" item-value="id"
                                        label="Código infracción" outlined dense>
                                    </v-select> -->
                                    <v-text-field :disabled="model.tipopapeleta!='RAS'" v-model="model.codigoinfraccion" label="Código infracción" outlined
                                        dense :rules="rules"></v-text-field>
                                </v-col>
                            </v-row>

                            <v-row no-gutters>
                                <v-col cols="12" md="2">
                                    <v-text-field v-model="model.fechainternado"
                                        label="Fecha internamiento" type="text"
                                        :rules="rules" required outlined dense
                                        v-mask="'##-##-####'" hint="dia-mes-año"
                                        persistent-hint>
                                    </v-text-field>
                                </v-col>
                                <v-col cols="12" md="3" class="pl-1">
                                    <v-text-field v-model="model.correo" label="Correo" outlined
                                        dense :rules="rules"></v-text-field>
                                </v-col>
                                <v-col cols="12" md="2" class="pl-1">
                                    <v-text-field v-model="model.telefono" label="Teléfono" outlined
                                        dense :rules="rules"></v-text-field>
                                </v-col>
                            </v-row>                                        

                            <v-row no-gutters>
                                <v-col cols="12" md="2">
                                    <v-text-field :disabled="model.tipopapeleta!='RAS'" v-model="model.placa" label="Placa" outlined
                                        dense :rules="rules"></v-text-field>
                                </v-col>
                                <v-col cols="12" md="4" class="pl-1">
                                    <v-select v-model="model.tipovehiculo" :items="tipoVehiculos"
                                        item-text="descripcion" item-value="itemgrupo"
                                        label="Tipo de vehículo" outlined dense :rules="rules">
                                    </v-select>
                                </v-col>
                                <v-col cols="12" md="4" class="pl-1">
                                    <v-select v-model="model.motivoingreso" :items="motivosIngreso"
                                        item-text="descripcion" item-value="itemgrupo"
                                        label="Motivo de ingreso" outlined dense :rules="rules">
                                    </v-select>
                                </v-col>                                
                            </v-row>
                            <v-row no-gutters>  
                                <v-col cols="12" md="2">
                                    <v-text-field v-model="model.nrodeposito" label="Boleta de internamiento" outlined
                                        dense :rules="rules"></v-text-field>
                                </v-col>  
                                <v-col cols="12" md="2" class="pl-1">
                                    <v-text-field v-model="model.actaentrega" label="Acta de entrega" outlined
                                        dense></v-text-field>
                                </v-col>                                                             
                                 <v-col cols="12" md="1" class="pl-1">
                                     <v-select v-model="model.servicio_grua" :items="[{id:'S',descripcion:'SI'},{id:'N',descripcion:'NO'}]"
                                        item-text="descripcion" item-value="id"
                                        label="Uso grua" outlined dense :rules="rules">
                                    </v-select>
                                </v-col>
                            </v-row>                            
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="store()" color="entidad" dark>GRABAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.deposito-internamiento.list'})"
                                        color="entidad" dark>CANCELAR
                                    </v-btn>
                                </v-col>
                            </v-row>

                        </v-card-text>
                    </v-card>
                </v-col>               

            </v-row>
        </v-form>
            </v-tab-item>

             <v-tab-item key="tab2">
                 Boleta de internamiento
             </v-tab-item>
             <v-tab-item key="tab3">
                 Acta de entrega
             </v-tab-item>
        </v-tabs-items>

       

        <v-dialog v-model="showLoader" persistent width="300" style="z-index:9999999">
            <v-card dark>
                <v-card-text>
                    Por favor espere...
                    <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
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

            <v-snackbar
        v-model="snackbar"
        :bottom="false"
        :left="false"
        :multi-line="true"
        :right="true"
        timeout="5000"
        :top="true"
        :vertical="false"
        color="entidad"
      >
        !Su operación se ha realizado con exíto!
        <v-btn color="white" text @click.prevent="snackbar=false">Cerrar</v-btn>
      </v-snackbar>

    </div>

</template>

<script>
    export default {
        data() {
            return {
                validForm: false,
                tab:null,
                rules: [v => !!v || "Campo requerido."],
                model: {
                    placa: null,
                    tipovehiculo: null,
                    motivoingreso: null,
                    papeleta: null,
                    correo: null,
                    servicio_grua: null,
                    fechainternado: null,
                    telefono: null,
                    nrodeposito: null,
                    tipopapeleta: null,
                    codigoinfraccion: null,
                    actaentrega: null
                },
                tipoVehiculos: [],
                motivosIngreso: [],
                tipoPapeletas: [],
                tipoInfracciones: [],
                showLoader: false,
                showErros: false,
                errores: [],
                snackbar: false
            };
        },
        created() {
            
        }, 
        mounted() {
            this.getTipoVehiculos();
            this.getMotivoIngreso();
            this.getTipoPapeletas();            
            this.model.fechainternado = moment(Date.now()).format("DD-MM-YYYY")
        },
        methods: {
            store() {
                let self = this;

                if (self.$refs.form.validate()) {

                    this.showLoader = true
                    axios
                        .post("api/deposito/depositoInternamiento", this.model)
                        .then(response => {
                            this.showLoader = false   
                            this.snackbar = true
                            this.$router.push({name:'app.deposito-internamiento.edit',params: { id: response.data.iteminternado }})                         
                        })
                        .catch(e => {
                            this.showLoader = false                            
                            if(e.response.status==422){
                                
                                let errors = Object.values(e.response.data.error);
                                this.errores = errors.flat();
                                this.showErros = true                                
                            }
                        });
                }
            },
            getTipoVehiculos() {
                let params = {
                    grupodatos: 'TIPOVE'
                }

                axios
                    .get("api/deposito/parametros",{params:params})
                    .then(response => {
                        this.tipoVehiculos = response.data.data;
                    })
                    .catch(e => {
                        console.log(e);
                    });
            },
            getMotivoIngreso() {
                let params = {
                    grupodatos: 'TIPEMB'
                }

                axios
                    .get("api/deposito/parametros",{params:params})
                    .then(response => {
                        this.motivosIngreso = response.data.data;
                    })
                    .catch(e => {
                        console.log(e);
                    });
            },
            getTipoPapeletas() {
                axios
                    .get("api/deposito/tipoPapeleta")
                    .then(response => {
                        this.tipoPapeletas = response.data.data;
                    })
                    .catch(e => {
                        console.log(e);
                    });
            },
            getTipoInfracciones() {
                let params = {
                    tipopapeleta: this.model.tipopapeleta
                }
                axios
                    .get("api/deposito/tipoPapeletaInfraccion",{params:params})
                    .then(response => {
                        this.tipoInfracciones = response.data.data;
                    })
                    .catch(e => {
                        console.log(e);
                    });
            },
            getDatosByPapeleta() {
                let data = {
                    tipopapeleta: this.model.tipopapeleta,
                    papeleta: this.model.papeleta,
                }

                this.model.codigoinfraccion = null
                this.model.placa = null
                axios
                    .post("api/deposito/datosByPapeleta",data)
                    .then(response => {
                        console.log(response.data);

                        if(response.data.status==0){
                            alert('La papeleta no existe, por favor ingrese la información requerida')
                        }else{
                            this.model.codigoinfraccion = response.data.data.cod_infraccion
                            this.model.placa = response.data.data.placa
                            //this.model.fechainternado = response.data.data.fec_papeleta
                        }
                    })
                    .catch(e => {
                        if(e.response.status==422){
                                
                                let errors = Object.values(e.response.data.error);
                                this.errores = errors.flat();
                                this.showErros = true                                
                            }
                    });
            },
           
        }
    }
</script>