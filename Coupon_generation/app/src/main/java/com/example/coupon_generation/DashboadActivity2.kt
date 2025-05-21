package com.example.coupon_generation

import android.os.Bundle
import android.view.View
import android.widget.Toast
import androidx.activity.enableEdgeToEdge
import androidx.activity.viewModels
import androidx.appcompat.app.AppCompatActivity
import androidx.core.view.ViewCompat
import androidx.core.view.WindowInsetsCompat
import androidx.lifecycle.Observer
import com.example.coupon_generation.databinding.ActivityDashboad2Binding
import com.example.coupon_generation.repos.GenerateRefferalCodeRepo
import com.example.coupon_generation.viewModels.GenerateRefferalCodeViewModel
import com.example.coupon_generation.viewModels.GenerateRefferalCodeViewModelFactory

class DashboadActivity2 : AppCompatActivity() {
    private lateinit var bind : ActivityDashboad2Binding
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        bind = ActivityDashboad2Binding.inflate(layoutInflater)
        setContentView(bind.root)
        val viewModel by viewModels<GenerateRefferalCodeViewModel> {GenerateRefferalCodeViewModelFactory(GenerateRefferalCodeRepo())}
         bind.inviteAfriendBTN.setOnClickListener {
             viewModel.generateRefferalCode()

         }

        viewModel.getRefferalCodeResults.observe(this, Observer { result ->
            if (result.isSuccessful && result != null){
                Toast.makeText(this, "code generated successiful, ${result.body()!!.referral_code}", Toast.LENGTH_SHORT).show()
                showCodeFragment()
            }else{Toast.makeText(this, "code not generated",Toast.LENGTH_SHORT).show()}


        })

    }

    private fun showCodeFragment() {
        supportFragmentManager.beginTransaction()
            .replace(R.id.fragmentContainer, ShareCodeFragment())
            .commit()
        bind.fragmentContainer.visibility = View.VISIBLE

    }
}