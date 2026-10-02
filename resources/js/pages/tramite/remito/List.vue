<template>
    <div>
        <v-card>

            <v-card-text>                
                <v-row>
                    <v-col cols="6">
                        <v-btn @click="$router.push({name:'app.tramite.remito.add'})" class="entidad" dark>
                            NUEVO
                            <v-icon right dark>mdi-file-plus-outline</v-icon>
                        </v-btn>
                    </v-col>
                    <v-col cols="6" class="d-flex justify-end">
                        <seleccionada @load="consultar()"></seleccionada>
                    </v-col>
                </v-row>                
                <v-row no-gutters>
                     <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="N° documento" v-model="filters.numero_doc" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="3">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Asunto" v-model="filters.asunto" @keyup.enter="consultar"></v-text-field>
                    </v-col>
                     <v-col cols="12" sm="3">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="N° documento inicial" v-model="filters.numero_doc_inicial" @keyup.enter="consultar"></v-text-field>
                    </v-col> 
                    <v-col cols="12" sm="2">
                        <v-select
                            v-model="filters.estado_id"
                            :items="dataEstados"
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
                        <th>Origen</th>                         
                        <th>Fecha</th>
                        <th>Remitente</th>
                        <th>Tipo doc.</th>   
                        <th>N° documento</th> 
                        <th>Destinatario</th> 
                        <th>Asunto</th>     
                        <th>Estado</th>                        
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index ) in items" :key="item.numero_emision">
                        <td>{{ from+index }}</td>
                        <td>
                            <v-btn        
                                v-if="item.can.edit"                                                       
                                text
                                small
                                color="entidad"
                                :to="{name:'app.tramite.remito.edit',params: { id: item.numero_emision }}"                                                                
                            >
                                EDIT.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn>                                                            
                            <v-btn text color="error" class="ma-2 white--text" small
                                @click="hojaRuta(item)">
                                HR.
                                <v-icon right dark>
                                    mdi-text-search
                                </v-icon>
                            </v-btn>                             
                        </td>             
                        <td>{{ (item.remito_inicial)?item.remito_inicial.tipo_documento.descripcion+'-'+item.remito_inicial.numero_doc_formateado:'' }}</td>             
                        <td>{{ item.fecha }}</td>
                        <td>{{ (item.empleado_emi_descripcion)?item.empleado_emi_descripcion:'S/R' }}</td>
                        <td>{{ item.tipo_documento.descripcion }}</td>  
                        <td>{{ item.numero_doc_formateado }}</td>
                        <td>
                            <p v-for="(item,index ) in item.destinos" :key="index">{{ item.dependencia.descripcion }}</p>
                        </td>
                        <td>{{ item.asunto }}</td>
                        <td>{{ item.estado.descripcion }}</td>
                    </tr>
                </tbody>
            </template>
        </v-data-table>

        <v-alert class="mt-2" dense type="info" v-else>
            No hay resultados para su busqueda.
        </v-alert>                                  

    </div>
</template>

<script>    
    import  { mapGetters } from 'vuex';      
    import Seleccionada from './../components/bandeja/Seleccionada.vue';

    export default {        
        components:{                                           
            Seleccionada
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
                dataEstados: [],                
                numero_emision: null                                                             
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
        computed: {
            ...mapGetters({           
                getAreaId: "auth/getAreaId",      
            }),            
        },
        mounted() {            
            this.consultar();
            this.getEstados();
        },
        methods: {
            consultar() {                

                this.$store.commit('util/showLoader',null,{ root:true })

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    numero_doc: this.filters.numero_doc,                            
                    asunto: this.filters.asunto,
                    estado_id: this.filters.estado_id,   
                    dependencia_id: this.getAreaId,
                    numero_doc_inicial : this.filters.numero_doc_inicial  
                }
                axios.get('api/tramite/remito',{params:params})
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
            getEstados() {
                let params = {
                    tabla: 'REMITO'
                }
                
                axios.get('api/tramite/estado', {
                        params: params
                    })
                    .then(response => {
                        this.dataEstados = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },                                 
            hojaRuta(item){
                window.open(`${baseURL}` + '/reporte/tramite/hoja-ruta/' + item.numero_emision);
            }                               
        }
    };
</script>

<style scoped>
</style>