<template>

<div>
    <v-form v-model="validForm" ref="form" lazy-validation>
        <v-row>            
            <v-col cols="3">
                <label for="">{{ inventario.descripcion}}</label>                
            </v-col>
            <v-col cols="2">
                <v-text-field dense
                    outlined label="Cantidad" v-model="model.cantidad" hide-details class="mb-1" show-size
                    truncate-length="15">
                </v-text-field>
            </v-col>            
            <v-col cols="4">
                    <v-select v-model="model.estado" :items="estados"
                        item-text="descripcion" item-value="id" label="Estado"
                        outlined dense>
                    </v-select>
            </v-col>
            <v-col cols="2" class="ml-1" v-if="model.id==null">
                <v-btn dark color="entidad" @click="guardar()">
                    <v-icon dark>
                        mdi-content-save-outline
                    </v-icon>                    
                </v-btn>
            </v-col>
            <v-col cols="1" class="ml-1" v-else>                
                <v-btn dark color="error" @click="eliminar()">
                    <v-icon dark>
                        mdi-minus
                    </v-icon>
                </v-btn>
            </v-col>
        </v-row>
    </v-form>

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
        props: ['iteminternado', 'inventario','inventarioregistrado'],
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "Campo requerido."],
                model: {
                    id: null,
                    iteminternado: null,
                    inventario_id: null,
                    cantidad: null,
                    estado: null,                    
                },
                baseUrl: baseURL,
                validForm: false,
                registado: false,
                estados: [
                    {id:'B',descripcion:'BUENO'},
                    {id:'M',descripcion:'MALO'},
                    {id:'R',descripcion:'REGULAR'},
                ],
                snackbar: false               
            }
        },
        mounted() {
            this.model.inventario_id = this.inventario.id                
            this.model.iteminternado = this.iteminternado 
            if(this.inventarioregistrado!=null){                
                this.model.id = this.inventarioregistrado.id
                this.model.iteminternado = this.inventarioregistrado.iteminternado
                this.model.inventario_id = this.inventarioregistrado.inventario_id
                this.model.cantidad = this.inventarioregistrado.cantidad
                this.model.estado = this.inventarioregistrado.estado
            }                        
        },
        methods: {           
            eliminar() {                            
                axios.delete('api/deposito/depositoInternamientoInventario/'+this.model.id)
                    .then(response => {   
                        this.snackbar = true                                         
                        this.model.id = null                        
                        this.model.cantidad = null
                        this.model.estado = null                                                
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            guardar() {
                if (this.$refs.form.validate()) {                   

                    axios
                        .post("api/deposito/depositoInternamientoInventario",this.model)
                        .then(response => {     
                            this.snackbar = true                       
                            this.model.id = response.data.id                                                               
                        })
                        .catch(e => { 
                            console.log(e)                          
                        });
                }
            },            
        }

    }
</script>

<style lang="scss" scoped>

</style>