package com.nextgenshield.ops;

import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;
import org.springframework.scheduling.annotation.EnableScheduling;

@SpringBootApplication
@EnableScheduling
public class NgsSecurityServicesApplication {

    public static void main(String[] args) {
        SpringApplication.run(NgsSecurityServicesApplication.class, args);
    }
}
