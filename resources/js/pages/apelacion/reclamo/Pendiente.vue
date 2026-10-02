<template>
    <div>
        <v-card>
            <v-card-text>               
                <v-row>
                    <v-col cols="12" sm="4">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Exp. administrativo" v-model="filters.nro_reclamo" @keyup.enter="consultar"></v-text-field>
                    </v-col> 
                    <v-col cols="12" sm="4">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Papeleta" v-model="filters.papeleta" @keyup.enter="consultar"></v-text-field>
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
                        <th>Estado</th>
                        <th>Tipo</th>
                        <th>Exp. adm</th>
                        <th>Fecha</th>   
                        <th>Papeleta</th> 
                        <th>Placa</th> 
                        <th>Fecha papeleta</th>                                                                   
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index ) in items" :key="index">
                        <td>{{ from+index }}</td>                        
                        <td>
                            <v-btn   
                                v-if="!item.reclamo_procesado"                                                                                      
                                text
                                small
                                color="entidad"
                                :to="{name:'app.apelacion.reclamo.atender',params: { id: item.id_reclamo_papeleta }}"                                                                
                            >
                                ATEN.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn> 
                            <v-btn v-if="item.reclamo_procesado" text color="error" class="ma-2 white--text" small
                                @click="verFiles(item)">
                                Esc.
                                <v-icon right dark>
                                    mdi-file-pdf-outline
                                </v-icon>
                            </v-btn>
                            <v-btn v-if="item.reclamo_procesado" text color="green" class="ma-2 white--text" small
                                @click="verSeguimientos(item.reclamo_procesado)">
                                Seg.
                                <v-icon right dark>
                                    mdi-text-search
                                </v-icon>
                            </v-btn>  
                            <v-btn v-if="item.reclamo_procesado" text color="error" class="ma-2 white--text" small
                                @click="eliminar(item)">
                                Eli.
                                <v-icon right dark>
                                    mdi-delete
                                </v-icon>
                            </v-btn>                                                                                                 
                        </td>
                        <td>
                            <span :style="{color:(item.reclamo_procesado)?'green':'entidad' }">
                                {{ (item.reclamo_procesado)?'PROCESADO':'PENDIENTE' }}  
                            </span>                           
                        </td>                        
                        <td>{{ item.tipo }}</td>
                        <td>{{ item.nro_reclamo }}</td>
                        <td>{{ item.fecha }}</td>  
                        <td>{{ item.papeleta }}</td>
                        <td>{{ item.placa }}</td>
                        <td>{{ item.fecha_papeleta }}</td>                        
                    </tr>
                </tbody>
            </template>
        </v-data-table>

        <v-alert class="mt-2" dense type="info" v-else>
            No hay resultados para su busqueda.
        </v-alert>

         <!-- seguimiento -->
        <seguimiento
        :dialog="dialog"
        @close="dialog=false"
        :numero_emision="numero_emision"
        v-if="dialog"
        ></seguimiento>        


    <!-- archivos -->
        <file
        :dialog="dialog_file"
        @close="dialog_file=false"
        :numero_emision="numero_emision"
        v-if="dialog_file"
        ></file>               

    </div>
</template>

<script>    
    import Seguimiento from './../components/Seguimiento.vue'; 
    import File from './../components/File.vue';   

    export default {     
        components:{            
            Seguimiento,  
            File          
        },
        data() {
            return {                
                filters: {},
                data: [],
                total: 0,
                from: 0,
                options: {
                   'items-per-page': 20
                },                
                headers: [],                
                rowsPerPageItems:{
                    'items-per-page-options': [20,15]
                }, 
                estados: [
                    {id:'PEN',descripcion:'PENDIENTE'},
                    {id:'PRO',descripcion:'PROCESADO'}
                ],        
                dialog:  false,
                numero_emision: null,   
                dialog_file: false,                                              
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

                this.$store.commit('util/showLoader',null,{ root:true })               

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    nro_reclamo: this.filters.nro_reclamo,   
                    papeleta: this.filters.papeleta,
                    estado: this.filters.estado                        
                }
                
                axios.get('api/deposito/apelacion/reclamo/pendiente',{params:params})
                    .then(response => {                        
                        this.$store.commit('util/hideLoader',null,{ root:true })
                        this.data = response.data.data
                        this.total = response.data.total
                        this.from = response.data.from
                    })
                    .catch(error => {
                        this.$store.commit('util/hideLoader',null,{ root:true })
                    })
            },          
            verSeguimientos(item){                              
                this.numero_emision = item.numero_emision
                this.dialog = true
            },
            closeSeguimientos(){
                this.numero_emision = null
                this.dialog = false
            },
            verFiles(item){                                     
                this.numero_emision = item.numero_emision
                this.dialog_file = true
            },  
            eliminar(item){
                let data = {
                    numero_emision: item.reclamo_procesado.numero_emision
                }
                axios.post('api/deposito/apelacion/reclamo/procesado/eliminar',data)
                .then(response=>{
                    this.consultar();
                    console.log(response.data)
                })
                .catch(e=>{
                    this.$store.commit('util/showError',e.response.data,{ root: true }) 
                    console.log(error)
                })
            }
        }
    };
</script>

<style scoped>
</style>