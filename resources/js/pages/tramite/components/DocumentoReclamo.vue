<template>
    <span>        
         <v-btn text color="info" class="ma-2 white--text" small
            @click="verEsca()">
            scan.
            <v-icon right dark>
                mdi-file-pdf-outline
            </v-icon>
        </v-btn>
        <v-btn v-if="ruta_archivo" text color="error" class="ma-2 white--text" small
            @click="verExp()">
            exp.
            <v-icon right dark>
                mdi-file-pdf-outline
            </v-icon>
        </v-btn>
    </span>
</template>

<script>
    export default {
        props: ['nro_reclamo','ruta_archivo'],
        methods: {            
            verEsca(){
                window.open(`http://onlinedoc.ctccallao.com.pe/${this.nro_reclamo}.pdf`);
            },
            verExp(){
                window.open(`${this.ruta_archivo}`);
            }
        }
    }
</script>

<style lang="scss" scoped>

</style>