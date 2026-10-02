<template>
    <div>
        <v-card>

            <v-card-text>

                <v-row no-gutters>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="N° orden libertad"
                            v-model="filters.nro_ordenlibertad" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="1">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Placa" v-model="filters.placa" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="1">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="Papeleta"
                            v-model="filters.papeleta" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="1">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="DNI"
                            v-model="filters.dni" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Nombre"
                            v-model="filters.nombre" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-select
                            v-model="filters.estado"
                            :items="estados"
                            outlined                                        
                            label="Estado"                                        
                            dense
                            required
                            item-value="id"
                            item-text="descripcion"
                            clearable
                            class="ml-1"
                            @change="consultar"
                        ></v-select>
                    </v-col>
                    <!-- <v-col cols="12" sm="2">
                        <v-select
                            v-model="filters.situacion"
                            :items="situaciones"
                            outlined                                        
                            label="Situación"                                        
                            dense
                            required
                            item-value="id"
                            item-text="descripcion"
                            clearable
                            class="ml-1"
                            @change="consultar"
                        ></v-select>
                    </v-col> -->
                     <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="ID deposito"
                            v-model="filters.id_deposito" @keyup.enter="consultar"></v-text-field>
                    </v-col>                    
                    <!-- <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="ID internamiento"
                            v-model="filters.iteminternado" @keyup.enter="consultar"></v-text-field>
                    </v-col> -->
                    <v-col cols="12" sm="2">
                        <v-btn class="ml-1" color="entidad" dark @click="consultar">Buscar</v-btn>
                    </v-col>
                </v-row>

            </v-card-text>

        </v-card>

        <v-data-table v-if="data.length>0" :headers="headers" :items="data" :options.sync="options"
            :server-items-length="total" dense hide-default-header :footer-props="rowsPerPageItems">
            <template v-slot:header="{ props: { headers } }">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Acciones</th>
                        <th>N° orden lib.</th>
                        <th>ID depo.</th>
                        <th>Boleta inter.</th>
                        <th>Placa</th>
                        <th>DNI</th>
                        <th>Nombres</th> 
                        <th>Papeleta</th> 
                        <th>Fecha ingreso</th>
                        <th>Fecha pago</th>                      
                        <th>Fecha liberado</th>                                          
                        <th>Dias inter.</th>
                        <th>Estado</th>       
                        <th>Monto total</th>                                                
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index) in items" :key="item.id_deposito">
                        <td>{{ index+1 }}</td>
                        <td>
                            <v-btn text :color="(item.total_imagenes>0)?'green':'entidad'" class="ma-2 white--text" small
                                @click="verImagen(item)">
                                IMAG.
                                <v-icon right dark>
                                    mdi-folder-multiple-image
                                </v-icon>
                            </v-btn>
                            <v-btn v-if="item.nro_ordenlibertad" text color="red" class="ma-2 white--text" small
                                @click="verOrdenLibertad(item)">
                                OL
                                <v-icon right dark>
                                    mdi-file-pdf-outline
                                </v-icon>
                            </v-btn>
                            <v-btn v-else text color="green" class="ma-2 white--text" small
                                @click="solicitaOrdenLibertad(item)">
                                S.O.L.
                                <v-icon right dark>
                                    mdi-lock-open-alert-outline
                                </v-icon>
                            </v-btn>
                        </td>
                        <td>{{ item.nro_ordenlibertad }}</td>
                        <td>{{ item.id_deposito }}</td>
                        <td>{{ (item.deposito_internamiento)?item.deposito_internamiento.nrodeposito:'' }}</td>
                        <td>{{ item.placa }}</td>
                        <td>{{ item.dni }}</td>                        
                        <td>{{ item.nombre}}</td> 
                        <td>{{ item.papeleta }}</td>  
                        <td>{{ item.fechaingreso }}</td>
                        <td>{{ item.fechapagotupa }}</td>
                        <td>{{ item.fechaliberado }}</td>                       
                        <td>{{ item.diasinternado }}</td>
                        <td>{{ item.estado_ok }}</td>                                                                 
                        <td>
                            <v-btn small @click="showDetalleMontoDeposito(item)" outlined rounded color="grey" dark> {{ item.total_monto }}</v-btn>                           
                        </td>
                    </tr>
                </tbody>
            </template>
        </v-data-table>

        <v-alert class="mt-2" dense type="info" v-else>
            No hay resultados para su busqueda.
        </v-alert>

         <v-dialog v-model="showLoader" persistent width="300" style="z-index:9999999">
            <v-card dark>
                <v-card-text>
                    Por favor espere...
                    <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
                </v-card-text>
            </v-card>
        </v-dialog>

        <deposito-imagen
        :dialog="dialogGaleria"
        @close="dialogGaleria=false"
        :iteminternado="iteminternado"
        v-if="dialogGaleria"
        ></deposito-imagen>

        <detalle-monto-deposito
        :dialog="dialogDetalleMontoDeposito"
        @close_modal_montos="dialogDetalleMontoDeposito=false"
        :id_deposito="id_deposito"
        v-if="dialogDetalleMontoDeposito"
        ></detalle-monto-deposito> 

    </div>
</template>

<script>
    import DepositoImagen from '../components/DepositoImagen'
    import DetalleMontoDeposito from '../components/DetalleMontoDeposito'
    export default {
        components: {
            DepositoImagen,
            DetalleMontoDeposito
        },
        data() {
            return {                
                filters: {},
                data: [],
                total: 0,
                options: {},
                showLoader: false,
                headers: [],
                estados: [
                    {id:'LIBERADO',descripcion:'LIBERADO'},
                    {id:'INTERNADO',descripcion:'INTERNADO'},
                    // {id:'PENDIENTE',descripcion:'PENDIENTE'},
                ],
                situaciones: [
                    {id:'INTERNADO',descripcion:'INTERNADO'},
                    {id:'ORDEN LIBERADO',descripcion:'ORDEN LIBERADO'},                    
                ],
                rowsPerPageItems:{
                    'items-per-page-options': [5,10,15]
                },
                dialogGaleria: false,
                iteminternado: null,
                dialogDetalleMontoDeposito: false,
                id_deposito: null
            }
        },
        watch: {
            options: {
                handler() {
                    this.consultar()
                },
                deep: true,
            },
        },
        computed: {},
        mounted() {
            this.consultar()
        },
        methods: {
            consultar() {

                this.showLoader = true

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    placa: this.filters.placa,
                    dni: this.filters.dni,
                    nombre: this.filters.nombre,
                    estado: this.filters.estado,
                    situacion: this.filters.situacion,
                    papeleta: this.filters.papeleta,
                    id_deposito: this.filters.id_deposito,
                    iteminternado: this.filters.iteminternado,
                    nro_ordenlibertad: this.filters.nro_ordenlibertad,
                }
                axios.get('api/deposito/depositoPapeleta',{params:params})
                    .then(response => {
                        // console.log(response)
                        this.showLoader = false
                        this.data = response.data.data
                        this.total = response.data.total
                    })
                    .catch(error => {
                        this.showLoader = false
                    })
            },  
            verImagen(item){         
                console.log(item)       
                if(item.iteminternado){
                    this.iteminternado = item.iteminternado
                    this.dialogGaleria = true 
                }else{
                    alert('No tiene número de internamiento')
                }                               
            },
            showDetalleMontoDeposito(item){                          
                if(item.id_deposito){
                    this.id_deposito = item.id_deposito
                    this.dialogDetalleMontoDeposito = true 
                }else{
                    alert('No tiene número de ID DEPOSITO')
                }                               
            },
            verOrdenLibertad(item){
                window.open(`${baseURL}`+'/reporte-orden-liberacion/'+item.id_deposito);
            },
            solicitaOrdenLibertad(item){
                let data = {
                    id_deposito: item.id_deposito
                }
                axios.post('api/deposito/solicitaOrdenLibertad',data)
                    .then(response => {
                        console.log(response)
                        this.showLoader = false
                        alert(response.data)
                    })
                    .catch(error => {
                        this.showLoader = false
                    })
            }     
        }
    };
</script>

<style scoped>
</style>