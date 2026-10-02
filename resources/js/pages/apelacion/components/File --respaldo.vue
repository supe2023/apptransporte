<template>

    <div>
        <v-dialog :value="dialog" max-width="600px" persistent>

            <v-card>
                <v-card-title>
                    <span>Archivos</span>
                </v-card-title>
                <v-card-text>
                    <v-row no-gutters>
                        <v-col cols="12">
                            <span v-for="(item,index) in data" :key="index">
                                <a :href="`${item.file}`" target="_black" v-if="item.exist">{{ item.name }}</a>
                                <span v-else>{{ item.name }}</span><br>
                            </span>
                        </v-col>                        
                    </v-row>
                </v-card-text>
                <v-divider></v-divider>
                <v-card-actions>
                    <v-btn depressed outlined @click="$emit('close')">Cerrar</v-btn>
                     <v-btn color="green" class="ma-2 white--text" @click="filesAcumulado()">
                                ver acumulado
                            </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>

</template>

<script>
    export default {
        props: ['numero_emision','dialog'],
        data() {
            return {
                data: []
            }
        },
        mounted() {
            this.getFiles()
        },
        methods: {
            getFiles() {
                let data = {
                    numero_emision: this.numero_emision
                }
                axios.post('api/deposito/apelacion/remito-files', data)
                    .then(response => {                        
                        this.data = response.data
                    })
                    .catch(e => {

                    });
            },

            filesAcumulado(item) {
                window.open(`${baseURL}` + '/reporte/apelacion/remito-files-acumulado/' + this.numero_emision);
            },
        }
    }
</script>

<style>

</style>