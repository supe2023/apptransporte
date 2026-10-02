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
                                    <v-row no-gutters class="py-2">
                                        <p class="title font-weight-bold mb-0">Editar internamiento</p>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="2">
                                            <v-select :disabled="model.tipopapeleta!='RAS'" v-model="model.tipopapeleta" :items="tipoPapeletas"
                                                item-text="descripcion" item-value="id" label="Tipo papeleta" outlined
                                                dense :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field :disabled="model.tipopapeleta!='RAS'" v-model="model.papeleta" label="Papeleta" outlined dense
                                                :rules="rules"></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <!-- <v-select v-model="model.codigoinfraccion" :items="tipoInfracciones"
                                        item-text="descripcion" item-value="id"
                                        label="Código infracción" outlined dense>
                                    </v-select> -->
                                            <v-text-field :disabled="model.tipopapeleta!='RAS'" v-model="model.codigoinfraccion" label="Código infracción"
                                                outlined dense :rules="rules"></v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="2">
                                            <v-text-field v-model="model.fechainternado" label="Fecha internamiento"
                                                type="text" :rules="rules" required outlined dense v-mask="'##-##-####'"
                                                hint="dia-mes-año" persistent-hint>
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1">
                                            <v-text-field v-model="model.correo" label="Correo" outlined dense
                                                :rules="rules"></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.telefono" label="Teléfono" outlined dense
                                                :rules="rules"></v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="2">
                                            <v-text-field :disabled="model.tipopapeleta!='RAS'" v-model="model.placa" label="Placa" outlined dense
                                                :rules="rules"></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1">
                                            <v-select v-model="model.tipovehiculo" :items="tipoVehiculos"
                                                item-text="descripcion" item-value="itemgrupo" label="Tipo de vehículo"
                                                outlined dense :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1">
                                            <v-select v-model="model.motivoingreso" :items="motivosIngreso"
                                                item-text="descripcion" item-value="itemgrupo" label="Motivo de ingreso"
                                                outlined dense :rules="rules">
                                            </v-select>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="2">
                                            <v-text-field v-model="model.nrodeposito" label="Boleta de internamiento"
                                                outlined dense :rules="rules"></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.actaentrega" label="Acta de entrega" outlined
                                                dense></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="1" class="pl-1">
                                            <v-select v-model="model.servicio_grua"
                                                :items="[{id:'S',descripcion:'SI'},{id:'N',descripcion:'NO'}]"
                                                item-text="descripcion" item-value="id" label="Uso grua" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                    </v-row>
                                    <v-row>
                                        <v-col xs12 class="d-flex justify-space-between">
                                            <v-btn @click="update()" color="entidad" dark>ACTUALIZAR
                                            </v-btn>
                                            <v-btn outlined
                                                @click="$router.push({name:'app.deposito-internamiento.list'})"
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
                <v-form v-model="validForm" ref="formBoleInte" lazy-validation>
                    <v-row>
                        <v-col cols="12" class="pt-0">
                            <v-card>
                                <v-card-text>                                    
                                    <v-row no-gutters>

                                        
                                        <v-col cols="12" md="2">
                                            <!-- <v-text-field v-model="model.quien_ordena" label="Quien ordena" outlined dense
                                                ></v-text-field> -->
                                                <v-select v-model="model.motivoingreso" :items="motivosIngreso"
                                                item-text="descripcion" item-value="itemgrupo" label="Motivo de ingreso"
                                                outlined dense :rules="rules" disabled>
                                            </v-select>
                                        </v-col>
                                        <!-- <v-col cols="12" md="4" class="pl-1">
                                            <v-text-field v-model="model.motivo" label="Motivo" outlined dense
                                                ></v-text-field>
                                        </v-col>                                        -->
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="2">
                                            <v-text-field v-model="model.placa" label="Placa" outlined dense
                                                :rules="rules" disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.horainternado" label="Hora" outlined dense
                                             v-mask="'##:##'" disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.fechainternado" label="Fecha" outlined dense
                                                :rules="rules" disabled></v-text-field>
                                        </v-col>                                        
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="2">
                                            <v-select v-model="model.tipovehiculo" :items="tipoVehiculos"
                                                item-text="descripcion" item-value="itemgrupo" label="Tipo de vehículo"
                                                outlined dense :rules="rules" disabled>
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.color" label="Color" outlined dense
                                                ></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.codigoinfraccion" label="Código infracción" outlined dense
                                                :rules="rules" disabled></v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="2">
                                            <v-text-field v-model="model.marca" label="Marca"
                                                outlined dense></v-text-field>
                                        </v-col>                                       
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.papeleta" label="Papeleta" outlined
                                                dense disabled></v-text-field>
                                        </v-col>
                                    </v-row>
                                    <!-- <v-row no-gutters>
                                        <v-col cols="12" md="4">
                                            <v-text-field v-model="model.policia" label="Policia"
                                                outlined dense></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1">
                                            <v-text-field v-model="model.delegacion" label="Delegación" outlined
                                                dense></v-text-field>
                                        </v-col>                                    
                                    </v-row> -->
                                    <v-row no-gutters>
                                        <v-col cols="12" md="4">
                                            <v-text-field v-model="model.chofer" label="Chofer del vehículo"
                                                outlined dense></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1">
                                            <v-text-field v-model="model.chofer_grua" label="Chofer de grua / Placa de grua" outlined
                                                dense></v-text-field>
                                        </v-col> 
                                        <!-- <v-col cols="12" md="4" class="pl-1">
                                            <v-text-field v-model="model.empresa" label="Empresa" outlined
                                                dense></v-text-field>
                                        </v-col>                                    -->
                                    </v-row>

                                    <v-row no-gutters>
                                         <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.nro_motor" label="N° motor" outlined
                                                dense></v-text-field>
                                        </v-col>
                                    </v-row>

                                    <fieldset>
                                        <legend>Tipo de motor</legend>
                                        <v-row no-gutters>
                                            <v-col cols="12" md="4">
                                                <v-checkbox
                                                v-model="model.ind_gasolinero"
                                                label="Gasolinero"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" md="4">
                                                <v-checkbox
                                                v-model="model.ind_petrolero"
                                                label="Petrolero"
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" md="4">
                                                <v-checkbox
                                                v-model="model.ind_gas "
                                                label="Gas"
                                                ></v-checkbox>
                                            </v-col>
                                        </v-row>
                                    </fieldset>
                                    
                                    <fieldset>
                                        <legend>Uso de vehículo</legend>
                                        <v-row no-gutters>
                                            <v-col cols="12" md="4">
                                                <v-checkbox
                                                v-model="model.ind_particular"
                                                label="Particular"                                            
                                                ></v-checkbox>
                                            </v-col>
                                            <v-col cols="12" md="4">
                                                <v-checkbox
                                                v-model="model.ind_servicio_publico"
                                                label="Servicio público"
                                                ></v-checkbox>
                                            </v-col>                          
                                        </v-row>
                                    </fieldset>
                                    <v-row>
                                        <v-col cols="4"> 
                                            <span><strong>PARTE EXTERIOR</strong></span>
                                            <inventario-list-component v-if="model.iteminternado" :iteminternado="model.iteminternado"
                                        :maestro_id="1"></inventario-list-component>
                                        </v-col>
                                         <v-col cols="4"> 
                                             <span><strong>PARTE INTERIOR</strong></span>
                                            <inventario-list-component v-if="model.iteminternado" :iteminternado="model.iteminternado"
                                        :maestro_id="2"></inventario-list-component>
                                        </v-col>
                                         <v-col cols="4"> 
                                             <span><strong>MOTOR</strong></span>
                                            <inventario-list-component v-if="model.iteminternado" :iteminternado="model.iteminternado"
                                        :maestro_id="3"></inventario-list-component>
                                        </v-col>
                                    </v-row>
                                     <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-text-field v-model="model.observacion" label="Observación"
                                                outlined dense :rules="rules"></v-text-field>
                                        </v-col>                                                                       
                                    </v-row>
                                    <v-row>
                                        <v-col xs12 class="d-flex justify-space-between">
                                            <v-btn @click="update()" color="entidad" dark>ACTUALIZAR
                                            </v-btn>
                                            <v-btn @click="reporte()" color="entidad" dark>REPORTE
                                            </v-btn>
                                            <v-btn outlined
                                                @click="$router.push({name:'app.deposito-internamiento.list'})"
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
            <v-tab-item key="tab3">

                <v-form v-model="validForm" ref="formBoleInte" lazy-validation>
                    <v-row>
                        <v-col cols="12" class="pt-0">
                            <v-card>
                                <v-card-text>                                    
                                    <v-row no-gutters>
                                        <v-col cols="12" md="3">
                                            <v-select v-model="model.tipopersona" :items="tipopersonas"
                                                item-text="descripcion" item-value="id" label="Propietario/Infractor"
                                                outlined dense>
                                            </v-select>
                                        </v-col> 
                                        <v-col cols="12" md="3" class="pl-1">
                                            <v-text-field v-model="model.deposito_papeleta.dni" label="DNI" outlined
                                                dense></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1">
                                            <v-text-field v-model="model.deposito_papeleta.nombre" label="Nombres" outlined
                                                dense></v-text-field>
                                        </v-col>
                                         <v-col cols="12" md="3" class="pl-1">
                                            <v-text-field v-model="model.deposito_papeleta.apellidos" label="Apellidos" outlined
                                                dense></v-text-field>
                                        </v-col>                                                                            
                                    </v-row>
                                    <v-row>
                                        <v-col cols="12" class="d-flex justify-space-between">
                                            <v-btn @click="update()" color="entidad" dark>ACTUALIZAR
                                            </v-btn>
                                            <v-btn @click="reporteActaEntrega()" color="entidad" dark>REPORTE
                                            </v-btn>
                                            <v-btn outlined
                                                @click="$router.push({name:'app.deposito-internamiento.list'})"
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
        </v-tabs-items>

        <v-dialog v-model="showLoader" persistent width="300" style="z-index:9999999">
            <v-card dark>
                <v-card-text>
                    Por favor espere...
                    <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
                </v-card-text>
            </v-card>
        </v-dialog>

        <v-snackbar v-model="snackbar" :bottom="false" :left="false" :multi-line="true" :right="true" timeout="5000"
            :top="true" :vertical="false" color="entidad">
            !Su operación se ha realizado con exíto!
            <v-btn color="white" text @click.prevent="snackbar=false">Cerrar</v-btn>
        </v-snackbar>

        <v-dialog v-model="showErros" max-width="30%" persistent>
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
                    <v-btn color="primary" text @click="showErros=false">Ok</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

    </div>

</template>

<script>
    import InventarioListComponent from './InventarioListComponent';
    export default {
        components: {            
            InventarioListComponent
        },
        data() {
            return {
                validForm: false,
                tab: null,
                rules: [v => !!v || "Campo requerido."],
                model: {
                    deposito_papeleta: {}
                },
                tipoVehiculos: [],
                motivosIngreso: [],
                tipoPapeletas: [],
                tipoInfracciones: [],
                showLoader: false,
                snackbar: false,
                showErros: false,
                errores: [],
                tipopersonas: [
                    {id:'P',descripcion:'PROPIETARIO'},
                    {id:'I',descripcion:'INFRACTOR'},
                ]

            };
        },
        created() {

        },
        mounted() {
            this.getTipoVehiculos();
            this.getMotivoIngreso();
            this.getTipoPapeletas();
            this.getTipoInfracciones();            
            //this.model.fechainternado = moment(Date.now()).format("DD-MM-YYYY");
            this.edit(this.$route.params.id)
        },
        methods: {
            edit(id) {
                axios.get('api/deposito/depositoInternamiento/' + id + '/edit')
                    .then(async response => {
                        this.model = response.data
                        if(!response.data.horainternado){
                            this.model.horainternado = moment(Date.now()).format("HH:mm");
                        }
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            update() {
                let self = this;
                console.log(this.model.fechainternado)
                if (self.$refs.form.validate()) {

                    this.showLoader = true
                    axios
                        .put("api/deposito/depositoInternamiento/" + this.model.iteminternado, this.model)
                        .then(response => {
                            this.showLoader = false
                            this.snackbar = true
                        })
                        .catch(e => {
                            //console.log(e)
                            this.showLoader = false
                            if (e.response.status == 422) {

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
                    .get("api/deposito/parametros", {
                        params: params
                    })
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
                    .get("api/deposito/parametros", {
                        params: params
                    })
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
            async getTipoInfracciones() {
                let params = {
                    tipopapeleta: this.model.tipopapeleta
                }
                axios
                    .get("api/deposito/tipoPapeletaInfraccion", {
                        params: params
                    })
                    .then(response => {
                        this.tipoInfracciones = response.data.data;
                    })
                    .catch(e => {
                        console.log(e);
                    });
            },       
            reporte(){
                window.open(`${baseURL}`+'/reporte-boleta-internamiento/'+this.model.iteminternado);
            }, 
            reporteActaEntrega(){
                window.open(`${baseURL}`+'/reporte-acta-entrega/'+this.model.iteminternado);
            },     


        }
    }
</script>