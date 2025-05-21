package com.example.coupon_generation

import android.content.Intent
import android.os.Bundle
import android.widget.Toast
import androidx.activity.enableEdgeToEdge
import androidx.appcompat.app.AppCompatActivity
import androidx.core.view.ViewCompat
import androidx.core.view.WindowInsetsCompat
import androidx.lifecycle.Observer
import com.example.coupon_generation.databinding.ActivityLogin2Binding
import com.example.coupon_generation.repos.LoginRepo
import com.example.coupon_generation.repos.SignupRepo
import com.example.coupon_generation.viewModels.LoginViewModel
import com.example.coupon_generation.viewModels.LoginViewModelFactory
import com.example.coupon_generation.viewModels.SignUpViewModel
import com.example.coupon_generation.viewModels.SignUpViewModelFactory

class LoginActivity2 : AppCompatActivity() {
    private lateinit var bind : ActivityLogin2Binding
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        bind = ActivityLogin2Binding.inflate(layoutInflater)
        setContentView(bind.root)
        bind.loginBTN.setOnClickListener {
            val email = bind.email.text.toString()
            val password = bind.password.text.toString()

            val viewModel = LoginViewModelFactory(LoginRepo( email, password )).create(
                LoginViewModel::class.java)

            viewModel.login()


            viewModel.loginResult.observe(this, Observer { result ->
                if(result.isSuccessful && result != null){
                    Toast.makeText(this, "login successful", Toast.LENGTH_SHORT).show()
                    val intent = Intent(this, DashboadActivity2::class.java)
                    startActivity(intent)
                }else{
                    Toast.makeText(this, "Error: result not successiful",Toast.LENGTH_SHORT).show()
                }

            })



        }



    }
}