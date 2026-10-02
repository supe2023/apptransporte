<template>
    <div>
        <v-card>
            <v-card-text class="py-0">  
                <v-row>
                    <v-col cols="6">
                       <cantidades v-if="showCantidades"></cantidades>
                    </v-col>
                    <v-col cols="6" class="d-flex justify-end">
                        <seleccionada @load="load()"></seleccionada>
                    </v-col>
                </v-row>                
                <v-row no-gutters>
                    <v-col cols="12" sm="3">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="N° documento" v-model="filters.numero_doc" @keyup.enter="consultar"></v-text-field>
                    </v-col>    
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Asunto" v-model="filters.asunto" @keyup.enter="consultar"></v-text-field>
                    </v-col>  
                    <v-col cols="12" sm="3">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="N° documento inicial" v-model="filters.numero_doc_inicial" @keyup.enter="consultar"></v-text-field>
                    </v-col> 
                    <v-col cols="12" sm="2">
                        <v-select
                            v-model="filters.estado_id"
                            :items="dataEstado"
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
                        <v-select
                            v-model="filters.prioridad_id"
                            :items="dataPrioridad"
                            outlined                                        
                            label="Prioridad"                                        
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
                        <!-- <th>Plazo</th>     -->
                        <th>Estado</th>                        
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index ) in items" :key="item.numero_emision">
                        <td>{{ from+index }}</td>
                        <td>
                            <v-tooltip bottom>
                            <template v-slot:activator="{ on }">
                            <v-btn    
                            v-if="item.destino.can.edit"                                                           
                                text
                                small
                                :color="item.destino.prioridad.color"
                                :to="{name:'app.tramite.recepcion.edit',params: { id: item.numero_emision }}" 
                                v-on="on"                                                               
                            >
                                EDIT.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn>
                            </template>
                            <span>{{ item.destino.prioridad.descripcion }}</span>
                        </v-tooltip>
                            <v-tooltip bottom>
                            <template v-slot:activator="{ on }">
                            <v-btn   
                            v-if="item.destino.can.atender"                                                            
                                text
                                small
                                :color="item.destino.prioridad.color"
                                :to="{name:'app.tramite.recepcion.atender',params: { id: item.numero_emision }}"
                                v-on="on"                                                                
                            >
                                ATEN.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn>  
                            </template>
                            <span>{{ item.destino.prioridad.descripcion }}</span>
                        </v-tooltip> 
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
                        <td>{{  (item.remitente)?item.remitente.full_name:item.empleado_emi_descripcion }}</td>
                        <td>{{ item.tipo_documento.descripcion }}</td>  
                        <td>{{ item.numero_doc_formateado }}</td>
                        <td>{{ item.destino.dependencia.descripcion }}</td>
                        <td>{{ item.asunto }}</td>
                        <!-- <td>{{ item.numero_dias_atencion }}</td> -->
                        <td>{{ item.destino.estado.descripcion }}</td>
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
    import Cantidades from './../components/Cantidades.vue';

    export default {
        components: {                                    
            Seleccionada,
            Cantidades
        },
        data() {
            return {                
                filters: {
                    estado_id: '1'
                },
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
                dataEstado: [],   
                dataPrioridad: [],
                numero_emision: null,
                showCantidades: false                                                   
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
            this.getEstado(); 
            this.getPrioridad();           
        },
        methods: {
            consultar() {                

                this.$store.commit('util/showLoader',null,{ root:true })

                this.showCantidades = false

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    numero_doc: this.filters.numero_doc,                    
                    asunto: this.filters.asunto,
                    estado_id: this.filters.estado_id,
                    dependencia_id: this.getAreaId,
                    numero_doc_inicial : this.filters.numero_doc_inicial,     
                    prioridad_id : this.filters.prioridad_id
                }
                axios.get('api/tramite/destino',{params:params})
                    .then(response => {      

                        this.$store.commit('util/hideLoader',null,{ root:true }) 

                        this.showCantidades = true                   
                        
                        this.data = response.data.data
                        this.total = response.data.total
                        this.from = response.data.from
                    })
                    .catch(error => {   
                        this.$store.commit('util/hideLoader',null,{ root:true })                      
                    })
            },
            getEstado() {
                let params = {
                    tabla: 'DESTINO'
                }
                
                axios.get('api/tramite/estado', {
                        params: params
                    })
                    .then(response => {
                        this.dataEstado = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            }, 
            getPrioridad() {
                axios.get('api/tramite/prioridad')
                    .then(response => {
                        this.dataPrioridad = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },                       
            hojaRuta(item){
                window.open(`${baseURL}` + '/reporte/tramite/hoja-ruta/' + item.numero_emision);
            },
            load(){               
                this.consultar();                                             
            }

        }
    };
</script>

<style scoped>
</style>