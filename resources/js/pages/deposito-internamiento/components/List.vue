<template>
    <div>
        <v-card>

            <v-card-text>

                <v-row>
                    <v-col cols="12">
                        <v-btn @click="$router.push({name:'app.deposito-internamiento.create'})" class="entidad" dark>
                            internamientos
                            <v-icon right dark>mdi-file-plus-outline</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
                <v-divider></v-divider>
                <v-row>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Placa" v-model="filters.placa" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="Papeleta"
                            v-model="filters.papeleta" @keyup.enter="consultar"></v-text-field>
                    </v-col>                                                           
                     <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="Boleta inter."
                            v-model="filters.nrodeposito" @keyup.enter="consultar"></v-text-field>
                    </v-col>  
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="Cant. dias desde"
                            v-model="filters.dia_desde" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined  label="Cant. dias hasta"
                            v-model="filters.dia_hasta" @keyup.enter="consultar"></v-text-field>
                    </v-col>                 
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
                        <th>ID depo.</th>
                        <th>Boleta inter.</th>
                        <th>Placa</th>   
                        <th>DNI</th> 
                        <th>Nombres</th> 
                        <th>Papeleta</th>     
                        <th>Fecha inter.</th>
                        <th>Dias inter.</th>
                        <th>Estado</th>                                                                                                             
                        <th>Código infracción</th>  
                        <th>Monto total</th>  
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index ) in items" :key="item.id_deposito">
                        <td>{{ index+1 }}</td>
                        <td>
                            <v-btn      
                                v-show="rol!='usuario'"                          
                                text
                                small
                                color="entidad"
                                :to="{name:'app.deposito-internamiento.edit',params: { id: item.iteminternado }}"                                                                
                            >
                                EDIT.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn>                           
                            <v-btn small text :color="(item.total_imagenes>0)?'green':'entidad'"
                                @click="registrarImagen(item)">
                                IMAG.
                                <v-icon right dark>
                                    mdi-folder-multiple-image
                                </v-icon>
                            </v-btn>
                            <v-btn v-if="item.deposito_papeleta && item.deposito_papeleta.situacion=='INTERNADO' && rol!='usuario'" text color="red" class="ma-2 white--text" small
                                @click="eliminar(item)">
                                Elim.
                                <v-icon right dark>
                                    mdi-delete
                                </v-icon>
                            </v-btn>
                        </td>                        
                        <td>{{ item.id_deposito }}</td>
                        <td>{{ item.nrodeposito }}</td>
                        <td>{{ item.placa }}</td>  
                        <td>{{ (item.deposito_papeleta)?item.deposito_papeleta.dni:'' }}</td>  
                        <td>{{ (item.deposito_papeleta)?item.deposito_papeleta.nombre:'' }}</td> 
                        <td>{{ item.papeleta }}</td> 
                        <td>{{ item.fechainternado }}</td>                                                
                        <td>{{ (item.deposito_papeleta)?item.deposito_papeleta.diasinternado:'' }}</td> 
                        <td>{{ (item.deposito_papeleta)?item.deposito_papeleta.estado_ok:'' }}</td>                                                                                                
                        <td>{{ item.codigoinfraccion }}</td> 
                        <td>
                            <v-btn small @click="showDetalleMontoDeposito(item)" outlined rounded color="grey" dark> {{ (item.deposito_papeleta)?item.deposito_papeleta.total_monto:0 }}</v-btn>                           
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

        <registrar-imagen
        :dialog="dialogImagen"
        @close="dialogImagen=false"
        :iteminternado="iteminternado"
        v-if="dialogImagen"
        ></registrar-imagen>    

        <detalle-monto-deposito
        :dialog="dialogDetalleMontoDeposito"
        @close_modal_montos="dialogDetalleMontoDeposito=false"
        :id_deposito="id_deposito"
        v-if="dialogDetalleMontoDeposito"
        ></detalle-monto-deposito>    

        <v-dialog
            v-model="showModalEliminar"
            max-width="600px"
        >
            <v-card>
            <v-card-title>
                <span>¿Esta seguro(a) de eliminar este registro ?</span>                        
            </v-card-title>
            <v-card-text>
                ID depo.: {{ item.id_deposito }}<br>
                Boleta inter.: {{ item.nrodeposito }}<br>
                Placa: {{ item.placa }}<br>
                DNI: {{ (item.deposito_papeleta)?item.deposito_papeleta.dni:'' }}
                Nombre: {{ (item.deposito_papeleta)?item.deposito_papeleta.nombre:'' }}<br>
                Papeleta: {{ item.papeleta }}<br>
                Estado: {{ item.estado }}<br>
                Código infracción: {{ item.codigoinfraccion }}
            </v-card-text>            
            <v-card-actions>
            <v-spacer></v-spacer>          
            <v-btn color="green darken-1" text @click="confirmar()">Confirmar</v-btn>
            <v-btn color="black darken-1" outlined text @click="cancelar()">Cancelar</v-btn>
            </v-card-actions>
            </v-card>
        </v-dialog> 

    </div>
</template>

<script>    
import Ls from '../../../services/ls'
import RegistrarImagen from '../components/RegistrarImagen'
import DetalleMontoDeposito from '../../components/DetalleMontoDeposito'
    export default {   
         components: {            
            RegistrarImagen,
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
                    {id:'CANCELADO',descripcion:'CANCELADO'},
                    {id:'INTERNADO',descripcion:'INTERNADO'},
                    {id:'PENDIENTE',descripcion:'PENDIENTE'},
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
                dialogImagen: false,
                dialogDetalleMontoDeposito: false,
                id_deposito: null,
                rol: null,
                item: {},
                showModalEliminar: false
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
            this.rol = Ls.get("rol"); 
            this.consultar()
        },
        methods: {
            consultar() {

                this.showLoader = true

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    placa: this.filters.placa,        
                    papeleta: this.filters.papeleta,
                    nrodeposito: this.filters.nrodeposito,                    
                    iteminternado: this.filters.iteminternado, 
                    id_deposito: this.filters.id_deposito, 
                    dia_desde: this.filters.dia_desde,
                    dia_hasta: this.filters.dia_hasta,
                }
                axios.get('api/deposito/depositoInternamiento',{params:params})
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
            registrarImagen(item){                          
                if(item.iteminternado){
                    this.iteminternado = item.iteminternado
                    this.dialogImagen = true 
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
            eliminar(value) {
                this.item = value
                this.showModalEliminar = true
            },       
            confirmar(){
                this.showLoader = true
               axios.delete('api/deposito/depositoInternamiento/'+this.item.iteminternado)
               .then(response => {
                   console.log(response)                   
                   this.showLoader = false
                   this.showModalEliminar = false
                   this.snackbar = true
                   this.consultar();                    
               })
               .catch(error=>{
                   console.log(error)
                   this.showLoader = false
               })                
            },    
            cancelar(){    
                this.item = {}            
                this.showModalEliminar = false
            },             
        }
    };
</script>

<style scoped>
</style>