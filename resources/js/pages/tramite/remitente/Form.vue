<template>
  <div>
    <v-form v-model="validForm" ref="form" lazy-validation>
      <v-card flat>
        <v-card-title>
          <span>Remitente</span>
        </v-card-title> 
        <v-card-text class="py-0">
          <v-row>           
            <v-col cols="12" class="mb-0">

              <v-row class="mb-1">
                <v-col cols="12" md="6">
                  <v-select
                    v-model="model.tipo_documento_id"
                    :items="dataTipoEmision"
                    item-text="descripcion"
                    item-value="id"
                    label="Tipo doc"                    
                    outlined
                    dense
                    :rules="rules"
                    @change="clear()"
                    hide-details
                  ></v-select>
                </v-col>

                <v-col cols="12" md="6">
                  <v-text-field
                    v-model="model.documento"
                    label="N° documento"
                    required
                    v-mask="
                      model.tipo_documento_id == '03'
                        ? '########'
                        : '###########'
                    "
                    outlined
                    dense
                    :rules="rules"
                    hide-details                                        
                  ></v-text-field>
                </v-col>                
              </v-row>

              <v-row class="mb-1">
                <v-col cols="12" md="4" v-if="model.tipo_documento_id=='03'">
                  <v-text-field
                    :rules="rules"
                    outlined
                    dense
                    v-model="model.apellido_paterno"
                    label="Apellido paterno"
                    required
                    hide-details
                  ></v-text-field>
                </v-col>
                <v-col cols="12" md="4" v-if="model.tipo_documento_id=='03'">
                  <v-text-field
                    :rules="rules"
                    outlined
                    dense
                    v-model="model.apellido_materno"
                    label="Apellido materno"
                    hide-details
                  ></v-text-field>
                </v-col>
                <v-col cols="12" md="4" v-if="model.tipo_documento_id=='03'">
                  <v-text-field
                    :rules="rules"
                    outlined
                    dense
                    v-model="model.nombre"
                    label="Nombres"
                    required
                    hide-details
                  ></v-text-field>
                </v-col>
              </v-row>

              <v-row>
                <v-col cols="12" md="12" v-if="model.tipo_documento_id!='03'">
                  <v-text-field
                    :rules="rules"
                    outlined
                    dense
                    v-model="model.razon_social"
                    label="Razón social"
                    required
                    hide-details
                  ></v-text-field>
                </v-col>
              </v-row>

              <v-row>                
                  <v-col cols="12" md="12">
                    <v-text-field
                      v-model="model.direccion"
                      label="Dirección"
                      outlined
                      dense
                      hide-details                    
                    ></v-text-field>
                  </v-col>                            
              </v-row>
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions class="d-flex justify-space-between">
          <v-btn @click="store()" color="entidad" dark
            >GRABAR</v-btn
          >        
          <v-btn @click="$emit('close')" color="entidad" dark>CERRAR</v-btn>
        </v-card-actions>
      </v-card>
    </v-form>
  </div>
</template>

<script>
export default {
  props: ["documento","tipo_documento_id"],
  data() {
    return {
      validForm: false,      
      rules: [(v) => !!v || "Campo requerido."],                
      model: {
        tipo_documento_id: null,        
      },
      dataTipoEmision: []
    };
  },
  mounted() {
    this.model.documento = this.documento,
    this.model.tipo_documento_id = this.tipo_documento_id
    this.getTipoEmision();
  },
  methods: {
    store() {
      if (this.$refs.form.validate()) {

           axios.post('api/tramite/remitente', this.model)
            .then(response => {
                this.$store.commit('util/showSnackbar', {}, { root: true })  
                this.$emit('setRemitente', response.data.documento)                        
            })
            .catch(e => {
                this.$store.commit('util/showError',e.response.data,{ root: true })
                console.log(e)
            })
      }
    },
    update() {
      if (this.$refs.form.validate()) {
        this.$store.commit("util/showLoader", null, { root: true });
          axios.put('api/tramite/remitente/'+this.model.documento,this.model)
            .then(r=>{
              this.$store.commit("util/hideLoader", null, { root: true });
              this.$emit('documento', r.data.documento)
                console.log(r)
            })
            .catch(e=>{
              this.$store.commit("util/hideLoader", null, { root: true });
              this.$store.commit("util/showErrors", e.response.data, {
                root: true,
              });
            })
      }
    },
    getTipoEmision() {
        let params = {
            origen_id: 2
        } 

        axios.get('api/tramite/tipo_emision',{params:params})
            .then(response => {
                this.dataTipoEmision = response.data
            })
            .catch(e => {
                console.log(e)
            })
    },
    clear(){
      this.model.nombre = null
      this.model.documento = null
      this.model.apellido_paterno = null
      this.model.apellido_materno = null
      this.model.razon_social = null
      this.model.direccion = null
    },
  },
};
</script>

<style scoped></style>
