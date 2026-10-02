<template>
    <div>
        <v-dialog :value="dialog" max-width="600px" persistent>
            <v-card>
                <v-card-title>
                    <span>Seguimiento de documento</span>
                </v-card-title>
                <v-card-text>
                    <seguimiento-tree :numero_emision="numero_emision"></seguimiento-tree>
                </v-card-text>
                 <v-divider></v-divider>
                <v-card-actions>                   
                    <v-btn color="black darken-1" outlined text @click="$emit('close')">Cerrar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>    
    import SeguimientoTree from './../components/respuesta/SeguimientoTree.vue';

    export default {
        props: ['numero_emision', 'dialog'],
        components: {            
            SeguimientoTree
        }
    }
</script>

<style lang="scss" scoped>

</style>