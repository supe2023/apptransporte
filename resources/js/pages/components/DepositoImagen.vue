<template>
    <div>
        <v-dialog :value="dialog" persistent width="60%">
            <v-card>
                <center><v-btn class="mt-1" @click="$emit('close')" color="entidad" dark>Cerrar Galería</v-btn></center>
                <v-card-text class="pb-0">
                    <v-row>
                        <v-col cols="4" v-if="data.length>0" v-for="item in data" v-bind:key="item.itemimagen">
                            <v-card>
                                <center>
                                <img alt="no disponible" style="margin-top:5px" :src="urlImg+item.nombreimagen" height="150" width="200"/> 
                                </center>                               
                                <v-card-subtitle>
                                    {{ (item.parametro)?item.parametro.descripcion:'' }}
                                </v-card-subtitle>
                                <v-card-actions>
                                    <center>
                                    <v-btn icon @click="verImagen(item)">
                                        <v-icon>mdi-eye</v-icon>
                                    </v-btn>
                                    </center>
                                </v-card-actions>
                            </v-card>                            
                        </v-col>
                        <v-col cols="12" v-if="data.length==0">
                            <v-alert class="mt-2" dense type="info">
                                    No hay resultados.
                                </v-alert>
                        </v-col>
                    </v-row>                   
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
    export default {
        props: ['iteminternado', 'dialog'],
        data() {
            return {
                data: [],
                urlImg: `${baseURL}` + '/storage/app/public/img/depositoImagen/'
            }
        },
        mounted() {
            this.index();
        },
        methods: {
            index() {
                let params = {
                    iteminternado: this.iteminternado
                }
                axios.get('api/deposito/depositoImagen', {
                        params: params
                    })
                    .then(response => {
                        console.log(response)
                        this.data = response.data
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            verImagen(item){
                window.open(`${baseURL}` + '/storage/app/public/img/depositoImagen/'+item.nombreimagen);
            }
        }

    }
</script>

<style lang="scss" scoped>

</style>