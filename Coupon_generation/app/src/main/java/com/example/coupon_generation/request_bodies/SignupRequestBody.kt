package com.example.coupon_generation.request_bodies

data class SignupRequestBody(
    val email: String,
    val name: String,
    val password: String
)