package com.example.coupon_generation.retrofit_package

import okhttp3.OkHttpClient
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory

object RetrofitClient {

    // Define the base URL of the API
    private const val BASE_URL = "http://192.168.100.38:8000/api/"


    val client = OkHttpClient.Builder()
        .addInterceptor { chain ->
            val newRequest = chain.request().newBuilder()
                .addHeader("Accept", "application/json")
                .build()
            chain.proceed(newRequest)
        }
        .build()


    private val retrofit by lazy {
Retrofit.Builder()
    .baseUrl(BASE_URL)
    .client(client)
    .addConverterFactory(GsonConverterFactory.create())
    .build()
    }

    val apiService: ApiService by lazy {
        retrofit.create(ApiService::class.java) // Create the service instance
    }
}




