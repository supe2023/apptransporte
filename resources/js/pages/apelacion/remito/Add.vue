<template>
    <div>
        <v-row>
            <v-col cols="12" class="pt-0">
                <v-card>
                    <v-card-text>
                        <v-form v-model="validForm" ref="form" lazy-validation>
                            <v-row no-gutters class="py-2">
                                <p class="title font-weight-bold mb-0">Elaborar</p>
                            </v-row>
                            <v-row no-gutters>
                                <v-col cols="12" md="2">
                                    <v-select v-model="model.tipo_documento_id" :items="dataTipoDocumento"
                                        item-text="descripcion" item-value="id" label="Documento" outlined dense
                                        :rules="rules" @change="getNextNroDoc()">
                                    </v-select>
                                </v-col>
                                <v-col cols="12" md="2" class="pl-1" v-if="model.tipo_documento_id!='004'">
                                    <v-text-field v-model="model.numero_doc" label="N° documento" outlined dense
                                        :rules="rules"></v-text-field>
                                </v-col>
                                <v-col cols="12" md="2" class="pl-1">
                                    <v-text-field v-model="model.fecha" label="Fecha" type="text" :rules="rules"
                                        required outlined dense v-mask="'##-##-####'" hint="dia-mes-año"
                                        persistent-hint>
                                    </v-text-field>
                                </v-col>
                            </v-row>
                            <v-row no-gutters>
                                <v-col cols="12">
                                    <v-textarea rows="2" outlined label="Asunto" auto-grow v-model="model.asunto"
                                        :rules="rules"></v-textarea>
                                </v-col>
                            </v-row>
                            <v-row no-gutters>
                                <v-col cols="12">
                                    <v-textarea rows="3" outlined label="Observaciones" auto-grow
                                        v-model="model.observacion"></v-textarea>
                                </v-col>
                            </v-row>
                            <v-row no-gutters>
                                <v-col cols="12">
                                   <v-text-field v-model="model.autoridad" label="Autoridad" outlined dense>
                                   </v-text-field>
                                </v-col>
                            </v-row>
                            <v-row no-gutters>
                                <v-col cols="12" md="4">
                                    <v-select v-model="model.dependencia_id" :items="dataDependencia"
                                        item-text="descripcion" item-value="id" label="Destino" outlined dense
                                        :rules="rules">
                                    </v-select>
                                </v-col>
                                <v-col cols="12" md="4" class="pl-1">
                                    <v-select disabled v-model="model.estado_id" :items="dataEstados"
                                        item-text="descripcion" item-value="id" label="Estado" outlined dense
                                        :rules="rules">
                                    </v-select>
                                </v-col>
                            </v-row>
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="store()" color="entidad" dark>GRABAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.apelacion.remito'})" color="entidad"
                                        dark>CANCELAR
                                    </v-btn>
                                </v-col>
                            </v-row>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>

        </v-row>
    </div>
</template>

<script>
    import { tipo_resolucion } from './../../../services/tipo_resolucion.service'
    export default {
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],
                dataDependencia: [],
                dataTipoDocumento: [],
                dataEstados: [],
                model: {
                    estado_id: '5',
                    tipo_documento_id: '001',
                    numero_doc: null
                },              
                dataTipoResolucion: tipo_resolucion  
            }
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.model.fecha = moment(Date.now()).format("DD-MM-YYYY")
        },
        methods: {
            getDependencias() {
                axios.get('api/deposito/apelacion/dependencia')
                    .then(response => {
                        this.dataDependencia = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getTipoDocumento() {
                axios.get('api/deposito/apelacion/tipoDocumentoDependencia')
                    .then(response => {
                        this.dataTipoDocumento = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getEstados() {
                let params = {
                    tabla: 'REMITO'
                }
                axios.get('api/deposito/apelacion/estado', {
                        params: params
                    })
                    .then(response => {
                        this.dataEstados = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            store() {
                if (this.$refs.form.validate()) {
                    axios.post('api/deposito/apelacion/remito', this.model)
                        .then(response => {
                            this.$router.push({
                                name: 'app.apelacion.remito.edit',
                                params: {
                                    id: response.data.numero_emision
                                }
                            })

                        })
                        .catch(e => {
                            console.log(e)
                        })
                }
            },
            getNextNroDoc(){                                   

                if(this.model.tipo_documento_id!='004'){                        
                    axios.post('api/deposito/apelacion/remito/nextNroDoc', this.model)
                    .then(response => {                    
                        this.model.numero_doc = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
                }else{
                    this.model.numero_doc = null   
                }                                             
            }
        }

    }
</script>

<style lang="scss" scoped>

</style>