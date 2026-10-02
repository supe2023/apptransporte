<template>

    <div>
        <v-card>
            <v-card-title>
                Orden liberación
            </v-card-title>                      
        </v-card>        

        <v-data-table v-if="ordenes.length>0" :headers="headers" :items="ordenes" :items-per-page="10" dense
            hide-default-header>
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
                            <v-btn text color="green" class="ma-2 white--text" small
                                @click="aprobarOrdenLiberacion(item)">
                                Validar
                                <v-icon right dark>
                                    mdi-check-circle
                                </v-icon>
                            </v-btn>
                             <!-- <v-btn :color="(item.total_imagenes>0)?'green':'entidad'" class="ma-2 white--text" small
                                @click="verImagen(item)">
                                Imagenes
                                <v-icon right dark>
                                    mdi-folder-multiple-image
                                </v-icon>
                            </v-btn> -->
                        </td>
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
                        <td>{{ item.Estado }}</td>                                                                 
                        <td>
                            <v-btn small @click="showDetalleMontoDeposito(item)" outlined rounded color="grey" dark> {{ item.total_monto }}</v-btn>                           
                        </td>                        
                    </tr>
                </tbody>
            </template>
        </v-data-table>

        <v-alert class="mt-2" dense type="info" v-else>
            No hay resultados.
        </v-alert>

        <v-dialog v-model="showLoader" persistent width="300" style="z-index:9999999">
            <v-card dark>
                <v-card-text>
                    Por favor espere...
                    <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
                </v-card-text>
            </v-card>
        </v-dialog>

        <v-dialog
            v-model="showModalAprobarLiberacion"
            max-width="600px"
        >
            <v-card>
            <v-card-title>
                <span>¿Esta seguro(a) de aprobar esta orden de liberación ?</span>                        
            </v-card-title>
            <v-card-text>
                ID deposito: {{ item.id_deposito }}<br>
                Estado: {{ item.Estado }}<br>
                Papeleta: {{ item.papeleta }}<br>
                Nombre: {{ item.nombre }}<br>
                Monto: {{ item.total_monto }}
            </v-card-text>            
            <v-card-actions>
            <v-spacer></v-spacer>          
            <v-btn color="green darken-1" text @click="confirmar()">Confirmar</v-btn>
            <v-btn color="black darken-1" outlined text @click="cancelar()">Cancelar</v-btn>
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
                showLoader: false,
                search: '',
                ordenes: [],
                options: {},
                showModalAprobarLiberacion: false,
                snackbar:false,
                item: {},
                headers: [
                ],
                dialogGaleria: false,
                iteminternado: null,
                dialogDetalleMontoDeposito: false,
                id_deposito: null
            }
        },
        mounted() {
            this.consultar();
        },
        watch: {
            options: {
                handler() {
                    this.consultar()
                },
                deep: true,
            },
        },
        methods: {
            consultar() {

                this.showLoader = true
                let data = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                }
                axios.post('api/deposito/ordenLiberacion', data)
                    .then(response => {
                        // console.log(response.data)
                        this.showLoader = false
                        this.ordenes = response.data
                    })
                    .catch(error => {
                        this.showLoader = false
                    })
            },
            aprobarOrdenLiberacion(value) {
                this.item = value
                this.showModalAprobarLiberacion = true
            },            
            confirmar(){
                this.showLoader = true
               axios.post('api/deposito/aprobarOrdenLiberacion',this.item)
               .then(response => {
                   console.log(response)                   
                   this.showLoader = false
                   this.showModalAprobarLiberacion = false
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
                this.showModalAprobarLiberacion = false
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
            } 

        }
    }
</script>

<style scoped>

</style>