package com.example.coupon_generation.repos

import com.example.coupon_generation.request_bodies.LoginRequestBody
import com.example.coupon_generation.responses.LoginResponse
import com.example.coupon_generation.retrofit_package.RetrofitClient
import retrofit2.Response

class LoginRepo(private val email : String, private val password: String) {
    val retrofit = RetrofitClient.apiService
    suspend fun login(): Response<LoginResponse>{
        val requestBody = LoginRequestBody(email, password)
        return retrofit.login(requestBody)
    }
}