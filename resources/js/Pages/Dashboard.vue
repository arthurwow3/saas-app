<template>
  <v-app>
    <v-main>
      <v-container class="py-10">
        <v-row class="mb-6" align="center" justify="space-between">
          <v-col cols="12" md="8">
            <h1 class="text-h3 font-weight-bold">Eclinic SaaS</h1>
            <p class="text-subtitle-1 text-medium-emphasis mt-2">
              Base Laravel monolítica com Vue, MongoDB, Horizon, Telescope e Mailhog.
            </p>
          </v-col>
          <v-col cols="12" md="4" class="text-md-end">
            <v-chip color="primary" size="large" variant="elevated">MVP Pronto</v-chip>
          </v-col>
        </v-row>

        <v-row>
          <v-col cols="12" md="4">
            <v-card rounded="xl" class="h-100">
              <v-card-title>Infraestrutura</v-card-title>
              <v-card-text>
                Docker Compose com `app`, `web`, `node`, `worker`, `mongodb`, `redis` e `mailhog`.
              </v-card-text>
            </v-card>
          </v-col>
          <v-col cols="12" md="4">
            <v-card rounded="xl" class="h-100">
              <v-card-title>Observabilidade</v-card-title>
              <v-card-text>
                Telescope para debug e Horizon para monitorar filas Redis no padrão SaaS.
              </v-card-text>
            </v-card>
          </v-col>
          <v-col cols="12" md="4">
            <v-card rounded="xl" class="h-100">
              <v-card-title>Frontend</v-card-title>
              <v-card-text>
                Vue 3 + Inertia + Vuetify com componentes prontos para acelerar CRUDs e dashboards.
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
      </v-container>
    </v-main>
  </v-app>
</template>
