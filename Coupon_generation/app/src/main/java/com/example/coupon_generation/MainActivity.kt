package com.example.coupon_generation

import android.content.Intent
import android.os.Bundle
import android.widget.Toast
import androidx.activity.enableEdgeToEdge
import androidx.activity.viewModels
import androidx.appcompat.app.AppCompatActivity
import androidx.core.view.ViewCompat
import androidx.core.view.WindowInsetsCompat
import androidx.lifecycle.Observer
import com.example.coupon_generation.databinding.ActivityMainBinding
import com.example.coupon_generation.repos.SignupRepo
import com.example.coupon_generation.viewModels.SignUpViewModel
import com.example.coupon_generation.viewModels.SignUpViewModelFactory

class MainActivity : AppCompatActivity() {
    private lateinit var bind :ActivityMainBinding
    private lateinit var viewModel: SignUpViewModel

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        bind = ActivityMainBinding.inflate(layoutInflater)
        setContentView(bind.root)


        bind.signupButton.setOnClickListener{
            val name = bind.nameTF.text.toString()
            val email = bind.emailTF.text.toString()
            val password = bind.passwordTF.text.toString()

            // Create a new ViewModel each time user submits (if needed)
            viewModel = SignUpViewModelFactory(SignupRepo(name, email, password)).create(SignUpViewModel::class.java)

            viewModel.signup()

            viewModel.signUpResult.observe(this) { result ->
                if (result.isSuccessful && result != null) {
                    Toast.makeText(this, "Registration successful", Toast.LENGTH_SHORT).show()
                    startActivity(Intent(this, LoginActivity2::class.java))
                }
            }

            viewModel.signUpError.observe(this) { error ->
                error.printStackTrace()
            }
            viewModel.signup()
        }

        }

    }
