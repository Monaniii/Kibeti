package com.example.coupon_generation

import android.annotation.SuppressLint
import android.content.ClipData
import android.content.ClipboardManager
import android.content.Context
import android.content.Intent
import android.os.Bundle
import androidx.fragment.app.Fragment
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.Toast
import androidx.fragment.app.viewModels
import androidx.lifecycle.Observer
import com.example.coupon_generation.databinding.FragmentShareCodeBinding
import com.example.coupon_generation.repos.FetchRefferalCodeRepo
import com.example.coupon_generation.viewModels.FetchRefferalViewModel
import com.example.coupon_generation.viewModels.FetchRefferalViewModelFactory

class ShareCodeFragment : Fragment() {
    private lateinit var bind: FragmentShareCodeBinding

    @SuppressLint("ServiceCast")
    override fun onCreateView(
        inflater: LayoutInflater, container: ViewGroup?,
        savedInstanceState: Bundle?
    ): View? {
        // Inflate the layout and bind the view
        bind = FragmentShareCodeBinding.inflate(inflater, container, false)
        bind.closeButton.setOnClickListener {
            parentFragmentManager.beginTransaction().remove(this@ShareCodeFragment).commit()
            requireActivity().findViewById<View>(R.id.fragmentContainer).visibility = View.GONE
        }


        // Initialize the ViewModel
        val viewModel by viewModels<FetchRefferalViewModel> {
            FetchRefferalViewModelFactory(FetchRefferalCodeRepo())
        }

        viewModel.fetchCodeResult.observe(viewLifecycleOwner, Observer { result ->
            if (result.isSuccessful && result.body() != null) {
                // Set the referral code in the EditText
                bind.codeEditText.setText(result.body()?.referral_code)
            } else {
                // Handle null or unsuccessful result
                Toast.makeText(requireContext(), "Failed to fetch referral code", Toast.LENGTH_SHORT).show()
            }
        })

        // Handle the copy button click
        bind.codeEditText.setOnClickListener {
            val referralCode = bind.codeEditText.text.toString()
            if (referralCode.isNotEmpty()) {
                // Get the ClipboardManager system service
                val clipboard = requireContext().getSystemService(Context.CLIPBOARD_SERVICE) as ClipboardManager
                val clip = ClipData.newPlainText("Referral Code", referralCode)
                clipboard.setPrimaryClip(clip)
                // Show a Toast message indicating that the code was copied
                Toast.makeText(requireContext(), "Referral code copied to clipboard", Toast.LENGTH_SHORT).show()
            } else {
                Toast.makeText(requireContext(), "Referral code is empty", Toast.LENGTH_SHORT).show()
            }
        }

        // Handle the share button click
        bind.shareButton.setOnClickListener {
            val referralCode = bind.codeEditText.text.toString()
            if (referralCode.isNotEmpty()) {
                val shareMessage = """
            🚀 Join me on the Kibeti App!
            Use my referral code: $referralCode to sign up and get started.
            
            📲 Download the app from the Play Store:
            https://play.google.com/store/apps/details?id=com.mb.kibeti
        """.trimIndent()

                val shareIntent = Intent().apply {
                    action = Intent.ACTION_SEND
                    putExtra(Intent.EXTRA_TEXT, shareMessage)
                    type = "text/plain"
                }

                // Start the share intent
                startActivity(Intent.createChooser(shareIntent, "Share via"))
                parentFragmentManager.beginTransaction().remove(this@ShareCodeFragment).commit()

            } else {
                Toast.makeText(requireContext(), "Referral code is empty", Toast.LENGTH_SHORT).show()

                requireActivity().findViewById<View>(R.id.fragmentContainer).visibility = View.GONE

            }
        }

        // Return the root view of the binding
        return bind.root
    }
}
